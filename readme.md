# 使用说明

## 功能简介

本仓库主要作用是在指定的私有仓库中拉取镜像，并启动它。它运行一个招商引资项目管理系统，目前包括两个容器，一个是 mariadb，另一个是 nginx。mariadb 负责提供数据库服务，nginx 负责提供app（静态页面）服务和 api 服务。api 服务依赖 mariadb容器提供的服务。

## 运行环境

- 本系统运行在 docker 容器中，需要在Linux服务器安装docker 环境。

项目的附件、缓存和日志通过docker 的目录映射统一存放在在volumes目录内。主要目的是：（1）方便重要数据的保存和迁移；（2）方便在宿主机上查看重要的程序运行状态信息。

## 安装方法

### 安装前配置

- 配置私服登陆信息。将env.priavte.reg.example文件复制一份，并命名为env.priavte.rege，并把私服登陆参数填写进去。
- 本系统需要从没有https服务的私服拉取镜像，因此，需要配置docker的配置文件/etc/docker/daemon.json 文件，添加如下内容：

  ```
  "insecure-registries": ["ip:port"]
  ```

- https配置。本系统支持自动配置免费证书服务。有两种方式来安装和更新证书，一是在安装阶段，二是在启动阶段。都需要把https证书有关信息配置好。将.env.https.example复制为.env.https，并修改里面的内容。重点是填上服务器所绑定的域名。

### 通用配置

1. 重要运行参数配置文件.env。将.env.example文件复制一份，并命名为.env,并把重要参数填写进去。
2. 私有仓库登录信息配置文件.env.private.reg。将.env.pivate.reg.example文件复制一份，并命名为.env.private.reg,并将私有仓库的重要信息填写进去。

### https配置和证书申请

1. 配置参数。如果系统需要 https 服务，在首次启动前，需先申请证书。本系统采用 Let's Encrypt 提供的免费证书。请确保.env.https 文件中的域名参数正确。

- 将.env.https.example文件复制一份，并命名为.env.https,并把重要参数填写进去。
- 将.nginx-https.conf.example文件复制一份，并命名为.nginx-https.conf,并把内部的域名改一下填写进去。## 启动方式

### 首次启动

首次启动的话，将从私有仓库下载镜像。在终端运行 start.sh 脚本。该脚本接受1个参数作为拟启动的镜像的tag，如果没有参数，则默认为latest。本脚本默认拉取的镜像名称为xmxt_mariadb_dist和xmxt_nginx_dist。

## 主要文件功能介绍

1. start.sh: 启动脚本，接受一个参数作为镜像的tag，如果没有参数，则默认为latest。
2. compose.yaml: docker-compose配置文件，定义了启动的容器、环境变量、目录映射和启动参数。
3. volumes: 存放系统运行时产生数据的目录。
4. .env.example: 配置文件模板，需要根据实际情况填写。
5. .env.private.reg.example: 私有仓库配置文件模板，需要根据实际情况填写。
