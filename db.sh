#!/bin/bash
# 设置工作目录 (非常重要，Cron 不会默认在脚本所在目录运行)
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" &>/dev/null && pwd -P)"
cd "$SCRIPT_DIR" || exit 1

docker exec xmxt_mariadb_dist backup_db.sh
# 设置中文时间参数
ctime=`date "+%Y年%m月%d日_%H时%M分%S秒"`
dbdir="./volumes/database_backups"
cd $dbdir
git config user.name "Backup Bot"
git config user.email "backup@localhost"
git add .
git commit -m "备份时间[$ctime]"
#git push  master
git push g  master
