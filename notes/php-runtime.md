# PHP runtime: CLI and web

CLI run:

```bash
php scripts/hello.php Student
```

The CLI process receives arguments through `$argv`. There is no HTTP request, no request line, no headers and no `$_GET` query parsing unless the script creates it itself.

Web run:

```bash
php -S localhost:8000 public/index.php
curl -i http://localhost:8000
```

With the built-in server, PHP receives an HTTP request and fills `$_SERVER` and request superglobals. The endpoint returns JSON and sets `Content-Type: application/json`.

`php -S` is useful for local learning. Production PHP applications usually place nginx or another web server in front of PHP-FPM, and public traffic enters through `public/index.php`.
