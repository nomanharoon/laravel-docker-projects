#!/bin/sh
set -e

cd /var/www/html

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

if [ ! -f .env ]; then
  echo "Missing .env file. Copy .env.production.example to .env and edit it."
  exit 1
fi

if [ -z "$APP_KEY" ]; then
  php artisan key:generate --force
fi

php artisan config:clear || true
php artisan cache:clear || true

if [ "$RUN_MIGRATIONS" = "true" ]; then
  php artisan migrate --force
fi

php artisan storage:link || true
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

exec "$@"
