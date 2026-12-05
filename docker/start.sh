#!/bin/bash
# Container entrypoint for Render (or any Docker host).
set -e
cd /var/www/html

export PORT="${PORT:-10000}"

if [ -z "${APP_KEY:-}" ]; then
    echo "!! APP_KEY is not set. Generate one locally with: php artisan key:generate --show"
fi

if [ -z "${DB_URL:-}${DATABASE_URL:-}${POSTGRES_URL:-}" ] && [ "${DB_CONNECTION:-}" != "sqlite" ] \
   && { [ -z "${DB_HOST:-}" ] || [ "${DB_HOST}" = "127.0.0.1" ] || [ "${DB_HOST}" = "localhost" ]; }; then
    echo "!! No database configured: DB_HOST points at this container. On Vercel connect a Neon database (Storage tab)."
fi

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data \
         storage/logs storage/app/public bootstrap/cache
mkdir -p /tmp/arena && chown www-data:www-data /tmp/arena && chmod 0777 /tmp/arena

php artisan config:cache
php artisan route:cache || php artisan route:clear
php artisan view:cache || true
php artisan storage:link >/dev/null 2>&1 || true

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force || echo "!! migrations failed — check the DB_* settings"
    if [ -n "${ADMIN_EMAIL:-}" ] && [ -n "${ADMIN_PASSWORD:-}" ]; then
        php artisan app:ensure-admin "$ADMIN_EMAIL" "$ADMIN_PASSWORD" || true
    fi
fi

chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX,o-rwx storage bootstrap/cache

# Quick self-check of the C++ sandbox (shows up in the Render logs).
sudo -n -u sandbox /usr/local/bin/arena-sandbox selftest || echo "!! sudo sandbox unavailable — student code will run as www-data"

exec apache2-foreground
