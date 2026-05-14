#!/bin/bash


# ===================== 封面输出 =====================
clear
echo -e "\033[36m=====================================================\033[0m"
echo -e "\033[32m      招商引资项目管理系统 附件自动备份程序         \033[0m"
echo -e "\033[33m   程序说明：每天自动备份前一天的附件并上传到GitHub  \033[0m"
echo -e "\033[36m=====================================================\033[0m"
echo ""
sleep 1

# ===================== 变量定义 =====================
# 1. 设置工作目录 (非常重要，Cron 不会默认在脚本所在目录运行)
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" &>/dev/null && pwd -P)"
cd "$SCRIPT_DIR" || exit 1
ATTACH_BASE="$SCRIPT_DIR/volumes/attachments"
BACKUP_DIR=$(realpath "${SCRIPT_DIR}/../xmxt_attach_hg_7z" 2>/dev/null)
PASSWORD="@"


# 3. 【新增】从同级 .env 文件读取密码
ENV_FILE="${SCRIPT_DIR}/.env"
DEFAULT_PASSWORD="@Tm753951hg" # 默认密码，以防 .env 缺失

if [ -f "${ENV_FILE}" ]; then
    # 从 .env 中提取 ATTACHMENT_PASSWORD 的值
    # grep 查找以 ATTACHMENT_PASSWORD= 开头的行
    # cut 截取 = 后面的内容
    # tr -d 去除可能的引号或空格
    ENV_PASSWORD=$(grep -E '^ATTACHMENT_PASSWORD=' "${ENV_FILE}" | cut -d '=' -f2- | tr -d '"' | tr -d "'" | xargs)
    
    if [ -n "${ENV_PASSWORD}" ]; then
        PASSWORD="${ENV_PASSWORD}"
        echo -e "\033[32m✅ 已从 .env 加载密码配置\033[0m"
    else
        PASSWORD="${DEFAULT_PASSWORD}"
        echo -e "\033[33m⚠️  .env 中未找到 ATTACHMENT_PASSWORD，使用默认密码\033[0m"
    fi
else
    PASSWORD="${DEFAULT_PASSWORD}"
    echo -e "\033[33m⚠️  未找到 .env 文件，使用默认密码\033[0m"
fi

# 调试输出（生产环境可注释掉，避免密码泄露到日志）
echo -e "\033[34m[DEBUG] 当前使用的密码长度: ${#PASSWORD}\033[0m"

# ===================== 步骤1：检查附件目录 =====================
echo -e "\033[34m[1/8] 检查附件目录是否存在...\033[0m"
if [ -d "${ATTACH_BASE}" ]; then
    echo -e "\033[32m✅ 目录存在：${ATTACH_BASE}\033[0m"
else
    echo -e "\033[31m❌ 错误：附件目录不存在，程序退出\033[0m"
    exit 1
fi

# ===================== 步骤2：检查备份目录 =====================
echo -e "\033[34m[2/8] 检查备份目录是否存在...\033[0m"
if [ -d "${BACKUP_DIR}" ]; then
    echo -e "\033[32m✅ 目录存在：${BACKUP_DIR}\033[0m"
else
    echo -e "\033[31m❌ 错误：备份目录不存在，程序退出\033[0m"
    exit 1
fi

# ===================== 步骤3：检查是否为Git仓库 =====================
echo -e "\033[34m[3/8] 检查是否为Git仓库...\033[0m"
if [ -d "${BACKUP_DIR}/.git" ]; then
    echo -e "\033[32m✅ 是合法Git仓库\033[0m"
else
    echo -e "\033[31m❌ 错误：不是Git仓库，程序退出\033[0m"
    exit 1
fi

# ===================== 步骤4：获取远程名 + 当前分支 =====================
echo -e "\033[34m[4/8] 获取Git远程仓库与分支...\033[0m"
cd "${BACKUP_DIR}" || exit 1

REMOTE_NAME=$(git remote | head -1)
BRANCH_NAME=$(git rev-parse --abbrev-ref HEAD)

echo -e "\033[32m✅ 远程仓库名：${REMOTE_NAME}\033[0m"
echo -e "\033[32m✅ 当前分支名：${BRANCH_NAME}\033[0m"

# ===================== 步骤5：检查7zz是否安装 =====================
echo -e "\033[34m[5/8] 检查7zz命令是否存在...\033[0m"
if command -v 7zz &> /dev/null; then
    echo -e "\033[32m✅ 7zz 已安装\033[0m"
else
    echo -e "\033[31m❌ 错误：未安装7zz，程序退出\033[0m"
    exit 1
fi

# ===================== 步骤6：计算【昨天】的目录名 day_YYYYMMDD =====================
echo -e "\033[34m[6/8] 计算前一天附件目录名称...\033[0m"
date_dir=$(date -d "yesterday" +'day_%Y%m%d')
echo -e "\033[32m✅ 昨日附件目录：${date_dir}\033[0m"

# ===================== 步骤7：检查目录是否存在 =====================
echo -e "\033[34m[7/8] 检查待备份目录是否存在...\033[0m"
TARGET_DIR="${ATTACH_BASE}/${date_dir}"
echo -e "\033[32m✅ 待备份目录：${TARGET_DIR}\033[0m"
if [ ! -d "${TARGET_DIR}" ]; then
    echo -e "\033[33mℹ️  今天没有需要备份的数据，程序退出\033[0m"
    exit 0
fi
echo -e "\033[32m✅ 目录存在，开始备份：${TARGET_DIR}\033[0m"

# ===================== 步骤8：压缩（最高压缩比 + 加密） =====================
echo -e "\033[34m[8/8] 开始7zz最高压缩备份...\033[0m"
7zz a -t7z -mx9 -mmt2 -p"${PASSWORD}" "${BACKUP_DIR}/${date_dir}.7z" "${TARGET_DIR}"

if [ $? -ne 0 ]; then
    echo -e "\033[31m❌ 压缩失败，程序退出\033[0m"
    exit 1
fi
echo -e "\033[32m✅ 压缩完成：${date_dir}.7z\033[0m"

# ===================== Git 提交并推送 =====================
echo -e "\033[34m[9/9] Git 提交并上传到GitHub...\033[0m"
cd "${BACKUP_DIR}" || exit 1
git config user.name "Backup Bot"
git config user.email "backup@localhost"
git add .
git commit -m "附件备份 $(date +'%Y-%m-%d %H:%M:%S')"

# 低优先级推送，防止内存爆、断连
nice -n 19 git push "${REMOTE_NAME}" "${BRANCH_NAME}"

if [ $? -eq 0 ]; then
    echo -e "\033[32m=====================================================\033[0m"
    echo -e "\033[32m        🎉 备份 + 上传GitHub 全部成功！\033[0m"
    echo -e "\033[32m=====================================================\033[0m"
else
    echo -e "\033[31m❌ Git推送失败，请检查网络或权限\033[0m"
    exit 1
fi