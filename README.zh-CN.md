<p align="right">
  <a href="README.md">English</a> | <strong>中文文档</strong>
</p>

# SuperKernel Skeleton

`super-kernel/skeleton` 是 SuperKernel 框架的项目模板。使用 Composer 从 Packagist 创建一个新应用：

```bash
composer create-project "super-kernel/skeleton:^1.0.0-alpha.2" my-app
```

项目使用 [SKERNEL](https://github.com/super-kernel-tools/skernel/releases) 构建和运行，项目的入口由 SKERNEL 自行写入。`skernel start` 会构建项目并启动其 Swoole 服务器，项目文件发生变化时还会重新启动。`skernel test` 会构建项目，并在 SKERNEL 为项目管理的 PHP 上运行测试。项目在 `skernel.json.dist` 中声明这些命令，以及用于格式化代码和检查代码格式的 `skernel format` 和 `skernel format:check`；只用于本机的设置写进被忽略的 `skernel.json`。创建项目时会询问是否仍要添加引导入口 `bin/bootstrap.php`；使用 SKERNEL 构建和启动的项目不需要它，因此默认回答为否。带有该入口的项目，在 `skernel build` 之后用 `skernel php bin/bootstrap.php swoole:start` 在受管 PHP 上启动，或者用你自己的、满足项目要求（包括 `ext-swoole`）的 PHP 启动。

`skernel start` 和 `skernel test` 会自行构建项目。以其他方式启动项目时，例如通过引导入口，请在执行 `composer install` 或 `composer update` 之后，以及修改带注解的类之后，再次运行 `skernel build`。
