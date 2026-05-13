#!/bin/bash

# ==============================================================================
# 生产环境安装脚本 (Start Dist)
# 功能：加载 compose-dist.up.yaml 及脱敏 env 文件启动容器
# ==============================================================================

set -e # 遇到错误立即退出

# 定义颜色代码
RED='\033[1;31m'
GREEN='\033[1;32m'
YELLOW='\033[1;33m'
BLUE='\033[1;34m'
PURPLE='\033[1;35m'
CYAN='\033[1;36m'
NC='\033[0m' # 重置颜色

# 获取当前脚本所在目录
script_dir=$(cd "$(dirname "${BASH_SOURCE[0]}")" &>/dev/null && pwd -P)
cd "$script_dir" || exit 1

# 从命令行参数获取 tag，如果没有则默认为 latest
TAG=${1:-latest}
# 预置配置，是否申请 https 证书
https_choice='n'

echo -e "${PURPLE}╔════════════════════════════════════════════════════════════════════════╗"
echo -e "${PURPLE}║                       ${CYAN}招商引资项目管理系统安装程序${PURPLE}                     ║"
echo -e "${PURPLE}╚════════════════════════════════════════════════════════════════════════╝${NC}"

# -------------------------- 1. 配置路径 --------------------------
docker_dir=""
private_reg_env_file="${docker_dir}.env.private.reg"
https_env_file="${docker_dir}.env.https"

# --------------------------- 2. 镜像配置 --------------------------
# 默认使用本地镜像
xmxt_mariadb_image="xmxt_mariadb_dist:${TAG}"
xmxt_nginx_image="xmxt_nginx_dist:${TAG}"
# -------------------------- 3. 前置检查 --------------------------
echo -e "${BLUE}[1] 检查配置文件...${NC}"

check_file() {
  if [ ! -f "$1" ]; then
    echo -e "${RED}❌ 错误：文件 $1 不存在，无法安装！${NC}"
    exit 1
  fi
}

check_file "$private_reg_env_file"
check_file "$https_env_file"


echo -e "${GREEN}✅ 配置文件检查通过${NC}"

# 通用函数：创建目录并设置安全可写权限
# 作用：无需root，无需chown，PHP/nginx可正常读写
create_and_set_dir() {
  local DIR="$1"
  local GREEN='\033[0;32m'
  local NC='\033[0m'

  # 不存在则创建
  if [ ! -d "${DIR}" ]; then
    mkdir -p "${DIR}"
    echo -e "${GREEN}✅ 目录 ${DIR} 创建成功${NC}"
  else
    echo -e "${GREEN}✅ 目录 ${DIR} 已存在${NC}"
  fi

  # 关键：不用 chown，只改权限，普通用户也能执行
  chmod -R 777 "${DIR}"
}

# -------------------------- 4. 初始化环境 --------------------------
echo -e "${BLUE}[2] 在宿主机上初始化目录映射所需要的目录...${NC}"

create_and_set_dir "./volumes"
echo -e "${GREEN}✅ 宿主机目录初始化完成${NC}"

# -------------------------- 5. https 证书申请 --------------------------
echo -e "${BLUE}[3] HTTPS 证书配置...${NC}"
# 询问用户是否启用 HTTPS
read -p "是否申请HTTPS证书？(y/n) (默认 n): " https_choice
if [[ "$https_choice" =~ ^[Yy]$ ]]; then
  
  # 1. 加载 HTTPS 环境变量 (无论是否新申请，都需要域名信息)
  if [ -f "$https_env_file" ]; then
    echo -e "${BLUE}正在加载 HTTPS 配置...${NC}"
    while IFS= read -r line; do
      [[ -z "$line" || "$line" =~ ^[[:space:]]*# ]] && continue
      line=$(echo "$line" | sed 's/^[[:space:]]*//;s/[[:space:]]*$//')
      export "$line"
    done < <(sed 's/\r$//' "$https_env_file")
    
    if [ -z "$DOMAIN_NAME" ]; then
      echo -e "${RED}❌ 错误：未能从 $https_env_file 中读取到 DOMAIN_NAME${NC}"
      exit 1
    fi
  else
    echo -e "${RED}❌ 错误：HTTPS 配置文件 $https_env_file 不存在${NC}"
    exit 1
  fi
  
  echo -e "${BLUE}[HTTPS] 正在通过临时 Nginx 容器申请证书...${NC}"
  
  # 确保存放验证文件的目录存在
  mkdir -p ./volumes/www-vol/.well-known/acme-challenge
  chmod -R 777 ./volumes/www-vol
  # --- 步骤 A: 临时启动 Nginx 容器 ---
  # 使用 nginx-cert.conf，映射 80 端口和验证目录
  TEMP_NGINX_NAME="temp-certbot-nginx"
  
  # 先停止可能存在的同名临时容器
  docker stop $TEMP_NGINX_NAME 2>/dev/null || true
  docker rm $TEMP_NGINX_NAME 2>/dev/null || true
  echo -e "${CYAN}-> 启动临时 Nginx 用于验证...${NC}"
  docker run -d --name $TEMP_NGINX_NAME \
    -p 80:80 \
    -v "$(pwd)/nginx-cert.conf:/etc/nginx/nginx.conf:ro" \
    -v "$(pwd)/volumes/www-vol:/var/www/certbot" \
    nginx:alpine
  # 等待 Nginx 启动
  sleep 2
  
  # 检查临时容器是否正常运行
  if ! docker ps | grep -q $TEMP_NGINX_NAME; then
    echo -e "${RED}❌ 临时 Nginx 启动失败，请检查日志: docker logs $TEMP_NGINX_NAME${NC}"
    exit 1
  fi
  # --- 步骤 B: 运行 Certbot (Webroot 模式) ---
  echo -e "${CYAN}-> 正在请求 Let's Encrypt 证书...${NC}"
  docker run -it --rm \
    -v ./volumes/letsencrypt:/etc/letsencrypt \
    -v ./volumes/www-vol:/var/www/certbot \
    certbot/certbot certonly --webroot \
    -w /var/www/certbot \
    -d ${DOMAIN_NAME} \
    --email ${DOMAIN_EMAIL} \
    --agree-tos \
    --non-interactive # 加上非交互模式，避免脚本卡住
  CERTBOT_EXIT_CODE=$?
  # --- 步骤 C: 清理临时 Nginx 容器 ---
  echo -e "${CYAN}-> 清理临时 Nginx 容器...${NC}"
  docker stop $TEMP_NGINX_NAME
  docker rm $TEMP_NGINX_NAME
  if [ $CERTBOT_EXIT_CODE -ne 0 ]; then
    echo -e "${RED}❌ 证书申请失败！${NC}"
    echo -e "${YELLOW}提示：请检查域名解析是否正确指向本机，以及防火墙是否开放 80 端口。${NC}"
    exit 1
  fi
  
  echo -e "${GREEN}✅ 证书申请成功！${NC}"
  #3. 验证证书文件是否存在 (无论是新申请的还是旧的)
  https_perm_file='./volumes/letsencrypt/live/'${DOMAIN_NAME}'/fullchain.pem'
  https_key_file='./volumes/letsencrypt/live/'${DOMAIN_NAME}'/privkey.pem'
  
  if [ ! -f "$https_perm_file" ] || [ ! -f "$https_key_file" ]; then
    echo -e "${RED}❌ 错误：证书文件不存在，无法启用 HTTPS。${NC}"
    echo -e "${YELLOW}请重新运行脚本并选择申请证书。${NC}"
    exit 1
  fi

  # 4. 让证书续期脚本可执行
  chmod +x renewhttps.sh
fi
# -------------------------- 6. 清理旧镜像 --------------------------
# 询问用户是否清理旧镜像
read -p "是否清理旧镜像？(y/n) (默认 n): " cleanup_choice
if [[ "$cleanup_choice" =~ ^[Yy]$ ]]; then 
  echo -e "${BLUE}[4] 正在清理旧容器和镜像...${NC}"
  
  # 1. 停止并删除所有名称以 xmxt_ 开头的容器
  # 使用 docker ps -aq --filter "name=xmxt_" 可以直接获取容器ID列表，更安全
  CONTAINERS=$(docker ps -aq --filter "name=xmxt_")
  
  if [ -n "$CONTAINERS" ]; then
    echo -e "${CYAN}-> 停止旧容器...${NC}"
    docker stop $CONTAINERS 2>/dev/null || true
    
    echo -e "${CYAN}-> 删除旧容器...${NC}"
    docker rm -f $CONTAINERS 2>/dev/null || true
  else
    echo -e "${GREEN}✅ 未发现需要清理的旧容器${NC}"
  fi

  # 2. 删除本地构建的 xmxt_ 开头的镜像
  IMAGES=$(docker images --format "{{.ID}} {{.Repository}}" | grep "xmxt_" | awk '{print $1}')
  
  if [ -n "$IMAGES" ]; then
    echo -e "${CYAN}-> 删除旧镜像...${NC}"
    docker rmi -f $IMAGES 2>/dev/null || true
    echo -e "${GREEN}✅ 旧镜像清理完成${NC}"
  else
    echo -e "${GREEN}✅ 未发现需要清理的旧镜像${NC}"
  fi
fi

# -------------------------- 7. 下载镜像 (核心逻辑) --------------------------

echo -e "${BLUE}[5] 正在加载私有仓库配置...${NC}"

# 加载私服配置
while IFS='=' read -r key value || [ -n "$key" ]; do
  [[ "$key" =~ ^[[:space:]]*# ]] && continue
  [[ -z "$key" ]] && continue
  key=$(echo "$key" | xargs)
  value=$(echo "$value" | xargs)
  value="${value%\"}"; value="${value#\"}"; value="${value%\'}"; value="${value#\'}"
  if [ -n "$key" ] && [ -n "$value" ]; then
    export "$key"="$value"
  fi
done < <(cat "$private_reg_env_file" | tr -d '\r')
if [ -z "$REGISTRY_URL" ] || [ -z "$REGISTRY_USER" ] || [ -z "$REGISTRY_PASS" ] || [ -z "$REGISTRY_PROJECT" ]; then
  echo -e "${RED}❌ 错误：私服配置不完整 (需 REGISTRY_URL, USER, PASS,PROJECT)${NC}"
  exit 1
fi
echo -e "${GREEN}✅ 私服配置加载成功: ${REGISTRY_URL}${NC}"
echo -e "${GREEN}✅ 私服配置: ${REGISTRY_URL}${NC}"
# 登录私服
echo -e "${BLUE}[6] 正在登录私有仓库...${NC}"
if echo "$REGISTRY_PASS" | docker login "$REGISTRY_URL" -u "$REGISTRY_USER" --password-stdin > /dev/null 2>&1; then
  echo -e "${GREEN}✅ 登录成功${NC}"
else
  echo -e "${RED}❌ 登录失败，请检查账号密码${NC}"
  exit 1
fi
# 拼接镜像完整名称
export xmxt_mariadb_image="${REGISTRY_URL}/${REGISTRY_PROJECT}/${xmxt_mariadb_image}"
export xmxt_nginx_image="${REGISTRY_URL}/${REGISTRY_PROJECT}/${xmxt_nginx_image}"

echo -e "${BLUE}MariaDB 镜像: ${xmxt_mariadb_image}${NC}"
echo -e "${BLUE}Nginx 镜像: ${xmxt_nginx_image}${NC}"
# 拉取镜像
echo -e "${BLUE}[7] 正在从私服拉取镜像...${NC}"
if docker pull "$xmxt_mariadb_image" && docker pull "$xmxt_nginx_image"; then
  echo -e "${GREEN}✅ 镜像拉取成功。${NC}"
else
  echo -e "${RED}❌ 镜像拉取失败！请检查网络或镜像标签是否正确。${NC}"
  exit 1
fi
# 复制工具
echo -e "${BLUE}[8] 正在安装附件备份工具...${NC}"
chmod +x ./atb
cp ./atb /usr/local/bin/atb
echo -e "${GREEN}✅ 附件备份工具安装成功！${NC}"
echo -e "${GREEN}🎉 安装完成！请运行 run.sh ${TAG} 来启动服务。${NC}"
