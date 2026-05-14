# 地方政府招商引资项目管理系统

## 主要功能

本系统的设计目的就是解决以上问题。通过对招商项目的全过程、全要素、规范化管理，达到对招商项目进行多维度汇总分析目的；同时规范管理项目重要档案资料，实现一键调阅、一目了然。满足不同场合需要，成为招商工作人员的高效数据助手。
具体情况请参考以下连接：<https://mp.weixin.qq.com/s/QEWcnvKXgxahpLtAjRzh2Q>

## 运行机制

本仓库主要作用是在指定的私有仓库中拉取镜像，并启动它。目前，启动的有两个容器：

- mariadb容器。提供数据库服务;
- nginx容器。负责提供app（静态页面）服务和 api 服务。api 服务依赖 mariadb容器提供的服务。

## 运行环境

本系统以docker容器方式运行，需要在Linux服务器安装docker 环境。

项目的附件、缓存和日志通过docker 的目录映射统一存放在在volumes目录内。主要目的是：（1）方便重要数据的保存和迁移；（2）方便在宿主机上查看重要的程序运行状态信息。

## 安装部署

### 安装前配置

本系统需要从私服拉取镜像，因此对要配置好访问私服的账号密码。

- 配置私服登陆信息。将env.priavte.reg.example文件复制一份，并命名为env.priavte.rege，并把私服登陆参数填写进去。
- 允许docker引擎连接非https私服。本系统需要从没有https服务的私服拉取镜像，因此，需要修改docker引擎的配置。具体方式是修改/etc/docker/daemon.json 文件，添加如下内容：

  ```json
  "insecure-registries": ["ip:port"]
  ```

  修改完成后，要重启docker服务。

- https配置。本系统支持自动配置免费证书服务。有两种方式来安装和更新证书，一是在安装阶段，二是在启动阶段。以上两种方式都需要把https证书有关环境配置好。具体是将.env.https.example复制为.env.https，并修改里面的内容。重点是填上服务器所绑定的域名。本系统采用 Let's Encrypt 提供的免费证书，请确保.env.https 文件中的域名参数正确。

### 安装方式

进入项目所在目录，运行./install.sh脚本。该脚本需要指定镜像的tag。当前最新的tag是1.0.13-x64。

```bash
cd ~/xmxt_docker_dist # 根据实际安装方式修改
./install.sh 1.0.13-x64
```

### 安装脚本主要流程

- 检查工作目录。本系统的数据都存放在volumes目录内。安装脚本将会检查该目录是否存在，如果不存在，则创建目录，并修改目录权限，以确保容器能读写目录。
- https证书配置。安装脚本会询问用户是否申请https证书。如果用户同意申请，则会检查https配置文件，通过以后就会申请证书，并安装在工作目录的./volumes/letsencrypt目录内。
- 清理旧镜像。安装脚本会询问用户是否清理旧镜像。如果同意，则会寻找以xmxt\adb和nginx镜像拉取到本地。
- 拉取新镜像。安装脚本会根据.env.private.reg文件提供的信息登录私有仓库，拉取指定tag的镜像。
- 安装工具。安装附件备份工具。该工具能够将系统前一天上传的附件压缩，然后上传到github。

## 启动服务

### 启动方式

成功安装后，进入项目目录，运行run.sh脚本，就可以启动服务。方式如下：

```bash
cd ~/xmxt_docker_dist # 先进入目录
./run.sh tag # 启动指定tag的镜像
```

### 启动主要流程``````

1. 从脚本参数中获取镜像tag,如果没有指定，则默认为latest。
2. 检查配置文件以下配置文件是否存在，如果不存在则报错退出：
   1. .env
   2. compose.yaml
   3. .env.private.reg
3. 检查工作目录volumes是否存在，如果不存在，则创建。
4. 让用户选择服务，默认为80。
5. 配置https服务。
   1. 询问用户是否启用https服务。如果选择是，则继续操作。
   2. 询问是否新申请https证书。如果是，则启动一个临时Nginx容器来申请Let's Encrypt证书。
   3. 验证https证书是否正确安装。就是检查volumes/letsencrypt/live/${domain.com}/fullchain.pem和volumes/letsencrypt/live/${domain.com}/privkey.pem，是否存在，否则报错退出。
   4. 如果https证书配置成功，则为nginx容器启用使用了https服务器的配置文件。
