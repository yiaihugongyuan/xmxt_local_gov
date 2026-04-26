#!/bin/bash

# ==============================================================================
# HTTPS 证书自动续期脚本
# ==============================================================================

# 1. 设置工作目录 (非常重要，Cron 不会默认在脚本所在目录运行)
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" &>/dev/null && pwd -P)"
cd "$SCRIPT_DIR" || exit 1

# 2. 加载环境变量 (如果 renew 命令需要 DOMAIN_NAME 等变量)
# 注意：certbot renew 通常会自动读取 /etc/letsencrypt 下的配置，
# 但为了保险起见，或者如果你要在续期后重载 Nginx，加载 env 是个好习惯。
if [ -f ".env.https" ]; then
  export $(grep -v '^#' .env.https | xargs)
fi

echo "[$(date)] 开始检查证书续期..."

docker run -it --rm \
    -v ./volumes/letsencrypt:/etc/letsencrypt \ 
    -v ./volumes/www-vol:/var/www/certbot certbot/certbot renew \
    --webroot  -w /var/www/certbot \ 
    --non-interactive \
    --quiet \
    --post-hook "docker  exec xmxt_nginx_dist nginx -s reload"

EXIT_CODE=$?

if [ $EXIT_CODE -eq 0 ]; then
  echo "[$(date)] ✅ 证书检查/续期完成。"
else
  echo "[$(date)] ❌ 证书续期失败，退出码: $EXIT_CODE" >&2
fi