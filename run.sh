#!/bin/bash

# ==============================================================================
# 生产环境启动脚本 (Start Dist)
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
# 预置配置
https_choice='n'
nginx_dist_conf='nginx-dist.conf';
nginx_cert_conf='nginx-cert.conf';
nginx_https_conf='nginx-https.conf';
nginx_conf=$nginx_dist_conf;

echo -e "${PURPLE}╔════════════════════════════════════════════════════════════════════════╗"
echo -e "${PURPLE}║                ${CYAN}开始启动招商项目管理系统${PURPLE}                     ║"
echo -e "${PURPLE}╚════════════════════════════════════════════════════════════════════════╝${NC}"

# -------------------------- 1. 配置路径 --------------------------
docker_dir=""
common_env_file="${docker_dir}.env"
compose_file="${docker_dir}compose.yaml"
https_env_file="${docker_dir}.env.https"
private_reg_env_file="${docker_dir}.env.private.reg"

# --------------------------- 2. 镜像配置 --------------------------
# 默认使用本地镜像
export xmxt_mariadb_image="xmxt_mariadb_dist:${TAG}"
export xmxt_nginx_image="xmxt_nginx_dist:${TAG}"

# -------------------------- 3. 前置检查 --------------------------
echo -e "${BLUE}[1] 检查配置文件...${NC}"

check_file() {
  if [ ! -f "$1" ]; then
    echo -e "${RED}❌ 错误：文件 $1 不存在！${NC}"
    exit 1
  fi
}

check_file "$common_env_file"
check_file "$compose_file"
check_file "$private_reg_env_file"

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

# -------------------------- 5. 端口配置 (可选) --------------------------
echo -e "${BLUE}[3] 服务端口配置...${NC}"
SERVICE_PORT=80
read -p "服务默认端口为 ${SERVICE_PORT}，是否保留？(直接回车保留，否则输入新端口): " input_port

# 如果用户输入了内容，则进行验证并更新
if [ -n "$input_port" ]; then
  # 验证是否为纯数字
  if ! [[ "$input_port" =~ ^[0-9]+$ ]]; then
    echo -e "${RED}❌ 端口号必须是数字${NC}"
    exit 1
  fi
  
  # 验证范围
  if [ "$input_port" -lt 1 ] || [ "$input_port" -gt 65535 ]; then
    echo -e "${RED}❌ 端口号必须在 1 到 65535 之间${NC}"
    exit 1
  fi
  
  SERVICE_PORT=$input_port
  echo -e "${BLUE}ℹ️ 已自定义服务端口为: ${SERVICE_PORT}${NC}"
else
  # 用户直接回车，保持默认值
  echo -e "${BLUE}ℹ️ 保留默认服务端口: ${SERVICE_PORT}${NC}"
fi
export SERVICE_PORT
echo -e "${BLUE}服务将暴露在端口: ${YELLOW}${SERVICE_PORT}${NC}"

# -------------------------- 6. https 配置 (可选) --------------------------
echo -e "${BLUE}[4] HTTPS 配置...${NC}"
# 询问用户是否启用 HTTPS
read -p "是否启用 HTTPS？(y/n) (默认 n): " https_choice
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

  # 2. 询问是否申请/更新证书
  read -p "是否需要申请/更新证书？(y/n) (默认 n): " cert_choice
  if [[ "$cert_choice" =~ ^[Yy]$ ]]; then 
    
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
  fi

  # 3. 验证证书文件是否存在 (无论是新申请的还是旧的)
  https_perm_file='./volumes/letsencrypt/live/'${DOMAIN_NAME}'/fullchain.pem'
  https_key_file='./volumes/letsencrypt/live/'${DOMAIN_NAME}'/privkey.pem'
  
  if [ ! -f "$https_perm_file" ] || [ ! -f "$https_key_file" ]; then
    echo -e "${RED}❌ 错误：证书文件不存在，无法启用 HTTPS。${NC}"
    echo -e "${YELLOW}请重新运行脚本并选择申请证书。${NC}"
    exit 1
  fi

  # 4. 设置最终使用的配置文件为 HTTPS 版本
  nginx_conf='nginx-https.conf'
  echo -e "${GREEN}✅ HTTPS 配置已就绪，将使用 ${nginx_conf}${NC}"
  # 5. 让证书续期脚本可执行
  chmod +x renewhttps.sh
fi

# 将配置文件路径暴露出来，供 compose 文件使用
export nginx_conf
# -------------------------- 7. 选择镜像 (核心逻辑) --------------------------

echo -e "${BLUE}[7] 正在加载私有仓库配置...${NC}"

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

# 拼接镜像完整名称
export xmxt_mariadb_image="${REGISTRY_URL}/${REGISTRY_PROJECT}/${xmxt_mariadb_image}"
export xmxt_nginx_image="${REGISTRY_URL}/${REGISTRY_PROJECT}/${xmxt_nginx_image}"
echo -e "${BLUE}MariaDB 镜像: ${xmxt_mariadb_image}${NC}"
echo -e "${BLUE}Nginx 镜像: ${xmxt_nginx_image}${NC}"
# 只要有一个镜像不存在，则尝试从私服拉取镜像
# 检查任一镜像是否不存在
# 使用 --format 确保匹配格式一致，-F 表示固定字符串匹配，-x 表示整行匹配
MARIADB_EXISTS=$(docker images --format "{{.Repository}}:{{.Tag}}" | grep -Fx "${xmxt_mariadb_image}" || true)
NGINX_EXISTS=$(docker images --format "{{.Repository}}:{{.Tag}}" | grep -Fx "${xmxt_nginx_image}" || true)
if [ -z "$MARIADB_EXISTS" ] || [ -z "$NGINX_EXISTS" ]; then
  # 询问用户是否从私服拉取镜像？
  read -p "部分镜像不存在，是否从私服拉取镜像？(y/n) (默认 n): " pull_choice
  # 如果回答否，则退出
  if [[ "$pull_choice" =~ ^[Yy]$ ]]; then
    echo -e "${YELLOW}提示：将尝试从私服拉取镜像...${NC}"
  else
    echo -e "${RED}❌ 错误：请手动拉取镜像并重新运行脚本。${NC}"
    exit 1
  fi


  # 登录私服
  echo -e "${BLUE}[8] 正在登录私有仓库...${NC}"
  if echo "$REGISTRY_PASS" | docker login "$REGISTRY_URL" -u "$REGISTRY_USER" --password-stdin > /dev/null 2>&1; then
    echo -e "${GREEN}✅ 登录成功${NC}"
  else
    echo -e "${RED}❌ 登录失败，请检查账号密码${NC}"
    exit 1
  fi

  if [ -z "$MARIADB_EXISTS" ]; then
    if docker pull "${xmxt_mariadb_image}"; then
      echo -e "${GREEN}✅ ${xmxt_mariadb_image}拉取成功${NC}"
    else
      echo -e "${RED}❌ ${xmxt_mariadb_image}拉取失败！请检查网络或镜像标签是否正确。${NC}"
      exit 1
    fi
  fi
  if [ -z "$NGINX_EXISTS" ]; then
    if docker pull "${xmxt_nginx_image}"; then
      echo -e "${GREEN}✅ ${xmxt_nginx_image}拉取成功${NC}"
    else
      echo -e "${RED}❌ ${xmxt_nginx_image}拉取失败！请检查网络或镜像标签是否正确。${NC}"
      exit 1
    fi
  fi
  # 拉取镜像
  echo -e "${BLUE}[9] 正在从私服拉取镜像...${NC}"
  if docker pull "$xmxt_mariadb_image" && docker pull "$xmxt_nginx_image"; then
    echo -e "${GREEN}✅ 镜像拉取成功${NC}"
  else
    echo -e "${RED}❌ 镜像拉取失败！请检查网络或镜像标签是否正确。${NC}"
    exit 1
  fi
fi
# -------------------------- 8. 清理旧服务 --------------------------
echo -e "${BLUE}[10] 正在停止旧服务并清理...${NC}"
# 优雅停止旧容器，避免端口冲突
docker compose  --env-file "$common_env_file" down --remove-orphans 2>/dev/null || true

# -------------------------- 9. 启动服务 --------------------------

echo -e "${BLUE}[11/9] 正在启动 Docker 服务...${NC}"
echo -e "${CYAN}Compose 文件: ${compose_file}${NC}"
echo -e "${CYAN}环境变量: ${common_env_file}${NC}"
echo -e "${CYAN}Nginx配置文件: ${nginx_conf}${NC}"
# 执行启动命令
docker compose  --env-file "$common_env_file"  up -d

if [ $? -eq 0 ]; then
  echo -e "${GREEN}✅ 服务启动成功！${NC}"
else
  echo -e "${RED}❌ 服务启动失败，请检查日志：docker compose logs${NC}"
  exit 1
fi

# -------------------------- 10. 状态展示 --------------------------
echo -e "\n${BLUE}服务状态：${NC}"
echo -e "------------------------------------------------------------"
docker compose  ps
echo -e "------------------------------------------------------------"

echo -e "\n${GREEN}🎉 生产环境已就绪！${NC}"
echo -e "${BLUE}访问地址:${NC} http://localhost:${SERVICE_PORT}"
echo -e "${BLUE}查看日志:${NC} docker compose -f ${compose_file} logs -f"