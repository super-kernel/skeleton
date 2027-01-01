<p align="right">
  <strong>English</strong> | <a href="README.zh-CN.md">中文文档</a>
</p>

# SuperKernel Skeleton

`super-kernel/skeleton` is the project template for the SuperKernel framework. Create a new application from Packagist with Composer:

```bash
composer create-project "super-kernel/skeleton:^1.0.0-alpha.2" my-app
```

The project is built and run with [SKERNEL](https://github.com/super-kernel-tools/skernel/releases), which writes the project's entry itself. `skernel start` builds the project and starts its Swoole server, and starts it over whenever the project's files change. `skernel test` builds the project and runs its tests on the PHP that SKERNEL manages for it. The project declares these commands in `skernel.json.dist`, together with `skernel format` and `skernel format:check`, which format the code and check its format; settings for one machine only go into an ignored `skernel.json`. Creating the project asks whether to add the bootstrap entry `bin/bootstrap.php` anyway; a project built and started with SKERNEL does not need it, so the answer defaults to no. A project with the entry starts on the managed PHP with `skernel php bin/bootstrap.php swoole:start` after `skernel build`, or with a PHP of your own that satisfies the project's requirements, including `ext-swoole`.

`skernel start` and `skernel test` build the project themselves. Run `skernel build` again after `composer install` or `composer update` and after changing annotated classes when you start the project another way, such as through the bootstrap entry.
