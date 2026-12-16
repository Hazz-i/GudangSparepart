FROM node:22-bookworm AS build
WORKDIR /var/www
RUN apt-get update && apt-get install -y --no-install-recommends \
        php-cli php-mbstring php-xml php-curl php-zip php-sqlite3 unzip \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY . .
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader \
    && npm ci \
    && npm run build

FROM php:8.3-fpm-bookworm AS runtime
WORKDIR /var/www

RUN apt-get update && apt-get install -y --no-install-recommends \
        libcurl4-openssl-dev libicu-dev libjpeg62-turbo-dev libonig-dev libpng-dev libzip-dev unzip \
    && docker-php-ext-configure gd --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" bcmath curl gd intl mbstring opcache pdo_mysql zip \
    && apt-get purge -y --auto-remove libcurl4-openssl-dev libicu-dev libjpeg62-turbo-dev libonig-dev libpng-dev libzip-dev \
    && rm -rf /var/lib/apt/lists/*

COPY --from=build --chown=www-data:www-data /var/www /var/www
COPY docker/php/production.ini /usr/local/etc/php/conf.d/zz-production.ini
COPY docker/php/www.conf /usr/local/etc/php-fpm.d/zz-www.conf

RUN mkdir -p storage/app storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]

FROM nginx:1.27-alpine AS web
COPY --from=build /var/www/public /var/www/public
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
RUN mkdir -p /var/www/storage/app/public \
    && ln -s /var/www/storage/app/public /var/www/public/storage
