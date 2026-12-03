#!/usr/bin/env bash
# Hopify backend - deploy/update on the Oracle VM.
# Run from /var/www/hopify as the www-data user (or root).
set -euo pipefail

APP_DIR="/var/www/hopify"
cd "${APP_DIR}"

echo "==> Pull latest code"
git pull --ff-only

echo "==> PHP dependencies (production)"
composer install --no-dev --optimize-autoloader --no-interaction

echo "==> Frontend assets (Vite)"
if [ -f package.json ]; then
  npm ci --omit=dev
  npm run build
fi

echo "==> Central database migrations"
php artisan migrate --force

echo "==> Tenant database migrations"
php artisan tenants:migrate --force || true

echo "==> Caches"
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Permissions"
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

echo "==> Restart queue worker"
systemctl restart hopify-queue || true

echo "Deploy done."
