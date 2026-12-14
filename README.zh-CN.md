<p align="right">
  <a href="README.md">English</a> | <strong>中文文档</strong>
</p>

# SuperKernel Skeleton

`super-kernel/skeleton` 是 SuperKernel 框架的项目模板。使用 Composer 从 Packagist 创建一个新应用：

```bash
composer create-project "super-kernel/skeleton:^1.0.0-alpha.2" my-app
```

项目使用 [SKERNEL](https://github.com/super-kernel-tools/skernel/releases) 构建和运行，项目的入口由 SKERNEL 自行写入。`skernel run swoole:start` 会构建项目并启动其 Swoole 服务器，`composer start` 运行的就是这条命令。创建项目时会询问是否仍要添加引导入口 `bin/bootstrap.php`；使用 SKERNEL 构建和启动的项目不需要它，因此默认回答为否。带有该入口的项目，在 `skernel build` 之后用 `php bin/bootstrap.php swoole:start` 启动。

执行 `composer install` 或 `composer update` 之后，以及修改带注解的类之后，请再次运行 `skernel build`；`composer test` 会先构建项目再运行测试。
