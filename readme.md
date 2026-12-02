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


## UI

The storefront and admin panel share one hand-written stylesheet
(`public/css/app.css`: design tokens as CSS custom properties, then layout,
components and pages), one small script (`public/js/app.js`: mobile menu,
delete confirmations, demo-login buttons) and self-hosted Inter / Space
Grotesk fonts (`public/fonts`, SIL OFL). There is no front-end build step and
no CDN dependency. Blade views live in `resources/views` (`layouts/app` is the
shell, `layouts/admin` adds the admin sidebar, `partials/` holds the icon
sprite, game card and field errors, `errors/` the error pages).


## End-to-end tests (Playwright)

`tests/e2e` holds a Playwright suite that runs against the Docker image:
every page (status, console errors, failed requests, broken images,
horizontal overflow at 1440 px and 360 px), access control, the main flows
of each role (register, log in/out, browse, search, cart, checkout, library,
profile with upload, admin create/edit/delete of games with covers, genres,
users and roles, transactions) and a smoke test through a
`/demo/orizin-gamestores` prefix-stripping proxy.

```sh
# 1. a throwaway MySQL and the app (see "Run with Docker" above)
docker network create orizin-e2e
docker run -d --name orizin-e2e-db --network orizin-e2e -e MYSQL_ROOT_PASSWORD=root \
  -e MYSQL_DATABASE=orizin -e MYSQL_USER=orizin -e MYSQL_PASSWORD=secret mysql:8.4
docker build -t orizin-gamestores .
docker run -d --name orizin-e2e-app --network orizin-e2e -p 127.0.0.1:8080:8080 \
  -e APP_KEY=base64:$(head -c 32 /dev/urandom | base64) -e APP_URL=http://127.0.0.1:8080 \
  -e DB_HOST=orizin-e2e-db -e DB_NAME=orizin -e DB_USER=orizin -e DB_PASSWORD=secret \
  --read-only --tmpfs /tmp orizin-gamestores

# 2. the tests
cd tests/e2e
npm ci
npx playwright install chromium        # once
BASE_URL=http://127.0.0.1:8080 npx playwright test
```

To include the prefix test, run a second app container with
`APP_URL=http://127.0.0.1:8081/demo/orizin-gamestores` and
`BASE_PATH=/demo/orizin-gamestores` (on port 8090, its own database), start
`node proxy.mjs 8081 /demo/orizin-gamestores http://127.0.0.1:8090` and add
`PREFIX_URL=http://127.0.0.1:8081/demo/orizin-gamestores` to the command.
The same steps run in CI on every pull request (`.github/workflows`).

`screenshots.spec.js` (run with `--config=screenshots.config.js`, `BASE_URL`
and `OUT_DIR`) walks every page as guest, member and admin and saves
full-page desktop and mobile JPEGs; it was used for the before/after
comparison of the UI revamp.
