# HTTP path observation

Site: `https://example.org/`

## Commands

```bash
nslookup example.org
curl -I https://example.org
curl -v https://example.org -o /dev/null
```

Observed fragments:

```text
Name: example.org
Address: 104.20.26.136
HTTP/2 200
content-type: text/html
* Connected to example.org (104.20.26.136) port 443
* SSL connection using TLSv1.3 / AEAD-CHACHA20-POLY1305-SHA256
> GET / HTTP/2
```

## Request path

1. I start with the URL `https://example.org/`. The scheme is `https`, the domain is `example.org`, and the path is `/`.
2. The client asks DNS for addresses for `example.org`. DNS returns IP addresses such as `104.20.26.136`; it does not return HTML.
3. The client chooses one IP address and opens a TCP connection to port `443`.
4. Over that TCP connection, the client and server perform a TLS handshake.
5. TLS verifies the certificate name and creates an encrypted channel.
6. Inside the TLS channel, the client sends an HTTP request: `GET / HTTP/2` with headers such as `Host` and `User-Agent`.
7. The server processes the HTTP request and returns an HTTP response with a status line and response headers.
8. `HTTP/2 200` means the HTTP layer succeeded. `content-type: text/html` tells the client how to interpret the body.
9. The browser or curl reads the body only after DNS, TCP, TLS and HTTP response headers have succeeded.

## Roles

- URL: the full address the client parses into scheme, host, path and optional query string.
- DNS: maps the domain name to IP addresses.
- IP: the network address used to reach the server host.
- TCP: the reliable connection to the server port.
- TLS: the encrypted and authenticated layer used by HTTPS.
- HTTP: the application protocol that carries request method, path, headers, status and body.
- Headers: metadata for request and response, for example `Host`, `User-Agent`, `content-type` and cache fields.
