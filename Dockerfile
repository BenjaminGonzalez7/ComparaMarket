# syntax=docker/dockerfile:1

# Etapa 1: PHP y dependencias Composer de Laravel (incluido Livewire Flux).
# Se instalan ANTES de compilar CSS porque Tailwind importa archivos desde vendor/.
FROM php:8.4-apache-bookworm AS php-deps

RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates git unzip zip \
    autoconf g++ make pkg-config \
    libicu-dev libonig-dev libpq-dev libzip-dev libssl-dev \
    libsasl2-dev libsnappy-dev libzstd-dev zlib1g-dev \
    && docker-php-ext-install -j2 bcmath intl mbstring opcache pdo_mysql pdo_pgsql zip \
    && rm -rf /var/lib/apt/lists/*

# MongoDB para el driver PHP de Laravel.
COPY --from=ghcr.io/php/pie:bin /pie /usr/local/bin/pie
RUN pie install mongodb/mongodb-extension:2.2.1 \
    && php -m | grep -qi '^mongodb$'

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress \
    --no-scripts --optimize-autoloader

# Etapa 2: frontend. npm necesita los CSS que Composer instaló en vendor/.
FROM node:24-bookworm-slim AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --include=optional --no-audit --no-fund
COPY . .
COPY --from=php-deps /var/www/html/vendor/ /app/vendor/
RUN npm run build

# Etapa 3: servidor web definitivo. Reutiliza PHP, MongoDB y Composer ya instalados.
FROM php-deps AS runtime
WORKDIR /var/www/html
COPY . .
COPY --from=frontend /app/public/build/ /var/www/html/public/build/

RUN php artisan package:discover --ansi \
    && a2enmod rewrite headers \
    && sed -i 's@DocumentRoot /var/www/html@DocumentRoot /var/www/html/public@' \
        /etc/apache2/sites-available/000-default.conf \
    && printf '%s\n' \
        '<Directory /var/www/html/public>' \
        '    AllowOverride All' \
        '    Require all granted' \
        '</Directory>' > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel \
    && mkdir -p storage/app/public storage/framework/cache/data \
        storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

ENV APP_ENV=production \
    APP_DEBUG=false

EXPOSE 10000

# Render define PORT; Apache escuchará en ese puerto.
# No ejecutar migraciones o seeders automáticamente.
CMD ["sh", "-c", "sed -i \"s/^Listen 80$/Listen ${PORT:-10000}/\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT:-10000}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
