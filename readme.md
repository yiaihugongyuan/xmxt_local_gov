# 使用说明

## 1. 主要作用

本仓库主要作用是在指定的私有仓库中拉取镜像，并启动它。它运行一个招商引资项目管理系统，包括两个容器，一个是 mariadb，一个是 nginx。mariadb 负责提供数据库服务，nginx 负责提供静态页面服务和 api 服务。api 服务又要用到 mariadb容器。
项目的附件、缓存和日志存放目录统一映射到volumes目录内，以方便旧数据的迁移，同时方便在宿主机上查看重要的程序运行状态信息。

## 2. 运行方法

启动之前，需要把带.example 后缀的配置文件中的内容正确填写，然后把.example后缀去掉。
然后，在终端运行 start_dist.sh 脚本。脚本接受一个参数作为拟启动的镜像的tag，如果没有参数，则默认为latest。
本脚本默认拉取的镜像名称为xmxt_mariadb_dist和xmxt_nginx_dist。
## 3. 主要文件功能介绍
1. start_dist.sh: 启动脚本，接受一个参数作为镜像的tag，如果没有参数，则默认为latest。
2. docker-compose.yml: docker-compose配置文件，定义了启动的容器。
3. volumes: 存放映射的目录。
4. .env.example: 配置文件模板，需要根据实际情况填写。
5. .env.private.reg.example: 私有仓库配置文件模板，需要根据实际情况填写。
