#!/usr/bin/env bash
set -e

cd /var/www/html

# Render injects $PORT; Apache must listen on it.
PORT="${PORT:-80}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:.*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Central database migrations (tenant databases are created and
# migrated automatically at clinic registration).
php artisan migrate --force

# Production caches.
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec supervisord -c /etc/supervisor/supervisord.conf
