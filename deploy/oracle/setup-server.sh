#!/usr/bin/env bash
# Hopify backend - Oracle Cloud Always Free VM provisioning.
# Target: Ubuntu 24.04 LTS (ARM Ampere A1 or x86), run as root
# or with sudo. Idempotent enough to re-run safely.
set -euo pipefail

APP_DIR="/var/www/hopify"
APP_USER="www-data"
PHP_VERSION="8.4"
DB_NAME="hopify_central"
DB_USER="hopify"

echo "==> System update"
apt-get update -y
apt-get upgrade -y

echo "==> Base tools"
apt-get install -y software-properties-common curl git unzip ufw fail2ban

echo "==> PHP ${PHP_VERSION} (ondrej PPA)"
add-apt-repository -y ppa:ondrej/php
apt-get update -y
apt-get install -y \
  php${PHP_VERSION}-fpm php${PHP_VERSION}-cli php${PHP_VERSION}-pgsql \
  php${PHP_VERSION}-mbstring php${PHP_VERSION}-xml php${PHP_VERSION}-curl \
  php${PHP_VERSION}-zip php${PHP_VERSION}-bcmath php${PHP_VERSION}-intl \
  php${PHP_VERSION}-gd php${PHP_VERSION}-redis php${PHP_VERSION}-opcache

echo "==> Composer"
if ! command -v composer >/dev/null 2>&1; then
  curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
fi

echo "==> Nginx"
apt-get install -y nginx

echo "==> PostgreSQL"
apt-get install -y postgresql postgresql-contrib
systemctl enable --now postgresql

echo "==> Redis"
apt-get install -y redis-server
systemctl enable --now redis-server

echo "==> Certbot"
apt-get install -y certbot python3-certbot-nginx

echo "==> Node.js (for Vite asset build)"
if ! command -v node >/dev/null 2>&1; then
  curl -fsSL https://deb.nodesource.com/setup_22.x | bash -
  apt-get install -y nodejs
fi

echo "==> Firewall (ufw)"
ufw allow OpenSSH
ufw allow 'Nginx Full'
ufw --force enable

echo "==> App directory"
mkdir -p "${APP_DIR}"
chown -R "${APP_USER}:${APP_USER}" "${APP_DIR}"

echo "==> Database role (CREATEDB is required for tenant databases)"
read -rsp "Password for PostgreSQL user '${DB_USER}': " DB_PASS
echo
sudo -u postgres psql -tc "SELECT 1 FROM pg_roles WHERE rolname='${DB_USER}'" | grep -q 1 || \
  sudo -u postgres psql -c "CREATE ROLE ${DB_USER} LOGIN CREATEDB PASSWORD '${DB_PASS}';"
sudo -u postgres psql -tc "SELECT 1 FROM pg_database WHERE datname='${DB_NAME}'" | grep -q 1 || \
  sudo -u postgres psql -c "CREATE DATABASE ${DB_NAME} OWNER ${DB_USER};"

echo "==> Fail2ban"
systemctl enable --now fail2ban

echo ""
echo "Server ready. Next steps:"
echo "  1. Clone the repo into ${APP_DIR}"
echo "  2. Copy .env.production.example to .env and fill it in"
echo "  3. Install the Nginx site (deploy/oracle/nginx-hopify.conf)"
echo "  4. Run deploy/oracle/deploy.sh"
echo "  5. Install the queue service (deploy/oracle/hopify-queue.service)"
