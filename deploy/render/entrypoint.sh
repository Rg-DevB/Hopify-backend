#!/usr/bin/env bash
set -e

cd /var/www/html

# Apache runs as www-data but inherits HOME=/root; libpq then tries
# to read /root/.postgresql/postgresql.crt for SSL connections and
# fails with "Permission denied". Point HOME at a readable dir.
export HOME=/tmp

# If no APP_KEY is provided via environment, generate an ephemeral
# one so the app can boot (sessions reset on each redeploy; set a
# fixed APP_KEY in Render for stability).
if [ -z "${APP_KEY:-}" ]; then
  export APP_KEY="$(php artisan key:generate --show)"
  echo "WARNING: ephemeral APP_KEY generated. Set APP_KEY in Render env vars for stability."
fi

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
