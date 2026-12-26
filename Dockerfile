FROM node:24-bookworm-slim AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js ./
COPY resources/js resources/js
COPY resources/sass resources/sass
RUN npm run build

FROM composer:2 AS composer

FROM php:8.3-apache-bookworm
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev libzip-dev unzip libjpeg62-turbo-dev libpng-dev libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" gd bcmath opcache pdo_mysql pdo_pgsql zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

RUN mkdir -p /var/www/azuriom && chown www-data:www-data /var/www/azuriom
WORKDIR /var/www/azuriom
COPY --chown=www-data:www-data . .
COPY --from=assets --chown=www-data:www-data /app/public/assets/ /var/www/azuriom/public/assets/
COPY --from=assets --chown=www-data:www-data /app/public/build/ /var/www/azuriom/public/build/
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
RUN printf '%s\n' \
    'expose_php=Off' \
    'display_errors=Off' \
    'upload_max_filesize=10M' \
    'post_max_size=16M' \
    > "$PHP_INI_DIR/conf.d/azuriom.ini"
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY --chmod=755 docker/entrypoint.sh /usr/local/bin/azuriom-entrypoint

USER www-data
RUN COMPOSER_HOME=/tmp/composer composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && ln -s ../storage/app/public public/storage
USER root

ENV AZURIOM_WEB_UPDATES=false
EXPOSE 80
ENTRYPOINT ["azuriom-entrypoint"]
CMD ["apache2-foreground"]
