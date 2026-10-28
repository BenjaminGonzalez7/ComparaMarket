# syntax=docker/dockerfile:1

# Etapa 1: compilar los assets de Laravel (Vite+ / "vp build")
FROM node:24-bookworm-slim AS frontend
WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci --include=optional --no-audit --no-fund
COPY . .
RUN npm run build

# Etapa 2: servidor PHP 8.4 + Apache para Laravel
FROM php:8.4-apache-bookworm

# Herramientas y bibliotecas necesarias para Laravel y el driver de MongoDB
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates git unzip zip \
    autoconf g++ make pkg-config \
    libicu-dev libonig-dev libzip-dev libssl-dev \
    libsasl2-dev libsnappy-dev libzstd-dev zlib1g-dev \
    && docker-php-ext-install -j2 bcmath intl mbstring opcache pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

# PIE es el instalador recomendado para extensiones PHP (PECL está obsoleto).
COPY --from=ghcr.io/php/pie:bin /pie /usr/local/bin/pie
RUN pie install mongodb/mongodb-extension:2.2.1 \
    && php -m | grep -qi '^mongodb$'

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress \
        --no-scripts --optimize-autoloader \
    && php artisan package:discover --ansi

COPY --from=frontend /app/public/build/ /var/www/html/public/build/

# Servir exclusivamente la carpeta public/, nunca la raiz del proyecto.
RUN a2enmod rewrite headers \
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

# Render define PORT; Apache debe escuchar en 0.0.0.0:PORT.
# No ejecutar migraciones ni seeders automaticamente en el arranque.
CMD ["sh", "-c", "sed -i \"s/^Listen 80$/Listen ${PORT:-10000}/\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT:-10000}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
