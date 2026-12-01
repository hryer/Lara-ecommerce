# Orizin game store (Laravel 13 on PHP 8.4 + Apache mod_php), listens on :8080.
# Designed for: read_only root fs, cap_drop ALL, no-new-privileges and a tmpfs
# on /tmp. Laravel's storage dir (sessions, compiled views, cache, uploaded
# pictures) lives in /tmp/storage (LARAVEL_STORAGE_PATH), so nothing else
# needs to be writable.

FROM php:8.4-apache-bookworm AS base
RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends unzip wget; \
    rm -rf /var/lib/apt/lists/*; \
    docker-php-ext-install -j"$(nproc)" pdo_mysql opcache
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

FROM base AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist

FROM base AS runtime
ARG GIT_SHA=unknown
LABEL org.opencontainers.image.title="orizin-gamestores-web" \
      org.opencontainers.image.source="https://github.com/hryer/Lara-ecommerce" \
      org.opencontainers.image.revision="${GIT_SHA}"

ENV APP_ENV=production \
    APP_DEBUG=false \
    APP_NAME=Orizin \
    LOG_CHANNEL=stderr \
    SESSION_DRIVER=file \
    CACHE_STORE=file \
    QUEUE_CONNECTION=sync \
    DB_CONNECTION=mysql \
    LARAVEL_STORAGE_PATH=/tmp/storage \
    APACHE_RUN_USER=www-data \
    APACHE_RUN_GROUP=www-data \
    APACHE_RUN_DIR=/tmp/apache2 \
    APACHE_LOCK_DIR=/tmp/apache2 \
    APACHE_PID_FILE=/tmp/apache2/apache2.pid

COPY docker/php.ini /usr/local/etc/php/conf.d/zz-app.ini
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
RUN set -eux; \
    a2enmod rewrite headers remoteip >/dev/null; \
    echo 'ServerName localhost' > /etc/apache2/conf-enabled/servername.conf; \
    sed -ri 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf; \
    sed -ri 's/^ServerTokens .*/ServerTokens Prod/; s/^ServerSignature .*/ServerSignature Off/' /etc/apache2/conf-available/security.conf; \
    printf '<IfModule mpm_prefork_module>\n StartServers 2\n MinSpareServers 2\n MaxSpareServers 4\n MaxRequestWorkers 12\n MaxConnectionsPerChild 500\n</IfModule>\n' > /etc/apache2/mods-available/mpm_prefork.conf

WORKDIR /var/www/html
COPY --from=vendor /app/vendor ./vendor
COPY . .
RUN set -eux; \
    rm -f public/storage; \
    ln -s /tmp/storage/app/public public/storage; \
    composer dump-autoload --no-dev --optimize --classmap-authoritative --no-interaction; \
    php artisan package:discover --ansi; \
    install -m 0755 docker/entrypoint.sh /usr/local/bin/docker-entrypoint-app; \
    install -m 0755 docker/demo-reset.sh /usr/local/bin/demo-reset; \
    rm -rf storage/logs/* storage/framework/*/* ; \
    chown -R root:root /var/www/html; \
    chmod -R a+rX /var/www/html

USER www-data
EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=5s --start-period=60s CMD wget -q --spider http://127.0.0.1:8080/healthz || exit 1
ENTRYPOINT ["docker-entrypoint-app"]
CMD ["apache2-foreground"]
