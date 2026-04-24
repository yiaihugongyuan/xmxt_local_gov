#!/bin/bash
# 本脚本用于申请https证书，需要配合 .env.https 文件使用
set -e
# 定义颜色代码
RED='\033[1;31m'
GREEN='\033[1;32m'
YELLOW='\033[1;33m'
BLUE='\033[1;34m'
PURPLE='\033[1;35m'
CYAN='\033[1;36m'
NC='\033[0m' # 重置颜色
echo -e "${BLUE}开始申请证书...${NC}"

# 加载.env.https文件的环境变量
if [ -f ".env.https" ]; then
  export $(grep -v '^#' .env.https | xargs)
  echo -e "${BLUE}将为${YELLOW}${DOMAIN_NAME}${NC}${BLUE}申请证书${NC}"
  docker run  -it --rm -p 80:80  -v ./volumes/letsencrypt:/etc/letsencrypt certbot/certbot certonly --manual --preferred-challenges dns  -d ${DOMAIN_NAME} --email ${DOMAIN_EMAIL} --agree-tos
  exit 0
else
  echo "警告：.env.https 文件不存在，无法加载环境变量"
  exit 1
fi
exit 0