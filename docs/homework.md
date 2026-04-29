# Homework 14-01 Reference: Runtime, nginx, php-fpm

Scope: runtime documentation and deployment-facing config only. No Laravel feature code from later lessons is included.

## Check

```bash
cat docs/runtime-nginx-php-fpm.md
nginx -t -c "$PWD/deploy/nginx-product-nsi.conf"
php-fpm -tt -y "$PWD/deploy/php-fpm-product-nsi.conf"
```

The nginx/php-fpm checks require local binaries. If Docker is used, run the same commands inside the nginx/php-fpm containers.
