#!/bin/bash
db_user=root
db_pass=${MYSQL_ROOT_PASSWORD}
date=$(date +%Y%m%d_%H%M%S)
mariadb-dump -u${db_user} -p${db_pass} xmxt2024 > /tmp/xmxt2024.sql
7zz a -sdel /var/databases/xmxt2024_${date}.7z /tmp/xmxt2024.sql
