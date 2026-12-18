#!/bin/sh
set -e

PORT_TO_USE="${PORT:-80}"
sed -i "s/__PORT__/${PORT_TO_USE}/g" /etc/nginx/sites-available/default

mkdir -p /var/www/storage/framework/cache/data \
         /var/www/storage/framework/sessions \
         /var/www/storage/framework/views \
         /var/www/storage/logs \
         /var/www/bootstrap/cache
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache /var/www/public/images

php artisan config:clear
DB_URL="${DATABASE_URL_UNPOOLED:-$DATABASE_URL}" php artisan migrate --force
DB_URL="${DATABASE_URL_UNPOOLED:-$DATABASE_URL}" php artisan db:seed --force

php artisan config:cache
php artisan route:cache
php artisan view:cache

php-fpm -D
exec nginx -g "daemon off;"
