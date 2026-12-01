# DEVELOPER

Andre ( Back End )

Angeline ( Documentation )

Harry Ermawan ( Back End + Front End ) [Project Leader]

Titus Efferian ( Documentation )


## TECH STACK

BOOTSTRAP
LARAVEL 5.2 (originally; ported to Laravel 13 / PHP 8.4 in 2026 to run as a demo)


## Run with Docker / Demo

Live demo: https://madlabs.tech/demo/orizin-gamestores/

The image (`ghcr.io/hryer/orizin-gamestores-web`) is built by GitHub Actions on
every push to `master`. It serves plain HTTP on port 8080 (Apache + PHP 8.4)
and needs a MySQL database:

```sh
docker build -t orizin-gamestores .
docker run --rm -p 8080:8080 \
  -e APP_KEY=base64:$(head -c 32 /dev/urandom | base64) \
  -e APP_URL=http://localhost:8080 -e BASE_PATH= \
  -e DB_HOST=mysql -e DB_PORT=3306 -e DB_NAME=orizin -e DB_USER=orizin -e DB_PASSWORD=secret \
  --read-only --tmpfs /tmp \
  orizin-gamestores
```

- On start the container migrates the database and, if it is empty, seeds the
  demo catalogue and accounts. `demo-reset` (inside the container) restores the
  pristine demo data and deletes uploaded pictures.
- When served under a path prefix, set `APP_URL` to the full public URL
  (e.g. `https://example.com/demo/orizin-gamestores`) and `BASE_PATH` to the
  prefix; all links, redirects and the session cookie follow it.
- `GET /healthz` answers 200 without touching the database.

Demo accounts (also shown on the login page):

| Role   | Email            | Password  |
|--------|------------------|-----------|
| Admin  | admin@gmail.com  | admin123  |
| Member | member@gmail.com | member123 |
