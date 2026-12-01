#!/bin/sh
# Container entrypoint: prepare the tmpfs-backed storage tree, wait for MySQL,
# install schema + demo data when the database is empty, then start Apache.
set -e
cd /var/www/html

# Laravel's storage dir lives on the /tmp tmpfs and starts empty.
S="${LARAVEL_STORAGE_PATH:-/var/www/html/storage}"
for d in "$S/app/public/games" "$S/app/public/users" "$S/app/private" \
         "$S/framework/cache/data" "$S/framework/sessions" \
         "$S/framework/views" "$S/logs" /tmp/apache2; do
    mkdir -p "$d"
done

if [ -z "${APP_KEY:-}" ]; then
    echo "WARNING: APP_KEY is not set; using a random key (sessions will not survive restarts)." >&2
    APP_KEY="base64:$(head -c 32 /dev/urandom | base64)"
    export APP_KEY
fi

php artisan demo:init

exec "$@"
