# Runtime map: nginx and PHP-FPM

```text
Browser -> nginx -> php-fpm -> public/index.php -> response
```

## Responsibilities

Browser sends an HTTP request and renders or displays the response.

nginx accepts the TCP/HTTP connection, serves static files from `public`, and forwards PHP requests to PHP-FPM. nginx does not execute PHP code.

php-fpm keeps PHP worker processes ready and executes the requested PHP entry point.

`public/index.php` is the front controller. Later, Laravel will boot from this file and route the request to controllers.

response travels back through PHP-FPM and nginx to the browser.

## Why web root is `public`

The web server root must point to `public` so only intended entry points and public assets are reachable. Internal files such as `storage`, `.env`, `vendor`, source code and database dumps can contain secrets or executable internals and must not be directly downloadable.

## Future Docker checks

This repository does not yet include a Docker environment. After it appears, I would verify the handoff with:

```bash
docker compose ps
docker compose logs nginx
docker compose logs php-fpm
curl -i http://localhost
```
