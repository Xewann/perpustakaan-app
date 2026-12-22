# syntax=docker/dockerfile:1

# ---------- 1. base ----------
FROM php:8.4-fpm-alpine AS base
RUN apk add --no-cache libpq \
 && apk add --no-cache --virtual .build-deps postgresql-dev \
 && docker-php-ext-install pdo_pgsql bcmath opcache \
 && apk del .build-deps
WORKDIR /var/www/html

# ---------- 2. vendor ----------
FROM composer:2 AS vendor
WORKDIR /app
COPY src/composer.json src/composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-reqs
COPY src/ ./
RUN composer dump-autoload --optimize --no-dev --no-scripts

# ---------- 3. assets ----------
FROM node:22-alpine AS assets
WORKDIR /app
COPY src/package.json src/package-lock.json ./
RUN npm ci
COPY src/ ./
COPY --from=vendor /app/vendor ./vendor
RUN npm run build

# ---------- 4. dev ----------
FROM base AS dev
ARG UID=1000
ARG GID=1000
RUN apk add --no-cache git unzip shadow \
 && usermod -u ${UID} www-data && groupmod -g ${GID} www-data
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# ---------- 5. app ----------
FROM base AS app
RUN { echo 'opcache.enable=1'; echo 'opcache.validate_timestamps=0'; } > /usr/local/etc/php/conf.d/opcache-prod.ini
COPY --from=vendor /app /var/www/html
COPY --from=assets /app/public/build /var/www/html/public/build
RUN php artisan package:discover --ansi \
 && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache
USER www-data

# ---------- 6. web ----------
FROM nginx:1.27-alpine AS web
COPY docker/nginx/prod.conf /etc/nginx/conf.d/default.conf
COPY --from=app /var/www/html/public /var/www/html/public