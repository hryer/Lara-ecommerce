#!/bin/sh
# Restore the pristine demo: drop all tables, re-run migrations + seeders,
# delete uploaded pictures and all sessions (everyone is logged out).
set -e
cd /var/www/html
php artisan migrate:fresh --seed --force
S="${LARAVEL_STORAGE_PATH:-/var/www/html/storage}"
rm -rf "$S"/app/public/games/* "$S"/app/public/users/* "$S"/framework/sessions/* "$S"/framework/cache/data/*
echo "demo-reset: done"
