# Hopify backend - Render (Docker) image.
# One container runs: Apache (web) + queue worker + scheduler loop
# via supervisord, because Render's free tier has no separate
# worker/cron services. See docs/deployment-render-neon.md.

# ---- Frontend assets (Vite) ----
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY resources ./resources
COPY vite.config.js ./
RUN npm run build

# ---- PHP application ----
FROM php:8.4-apache

RUN apt-get update && apt-get install -y \
    libpq-dev libzip-dev libpng-dev libonig-dev libxml2-dev libicu-dev \
    unzip git supervisor \
    && docker-php-ext-install pdo_pgsql mbstring xml curl zip bcmath intl gd opcache \
    && pecl install redis && docker-php-ext-enable redis \
    && a2enmod rewrite \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

# Apache serves Laravel's public/ directory
RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|' /etc/apache2/sites-available/000-default.conf

COPY deploy/render/supervisord.conf /etc/supervisor/conf.d/hopify.conf
COPY deploy/render/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
