FROM php:8.4-fpm-alpine

# Установка необходимых пакетов для компиляции PHP-расширений
RUN apk add --no-cache \
        $PHPIZE_DEPS \
        postgresql-dev \
        bash \
        libzip-dev \
        openssl-dev \
        oniguruma-dev \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && docker-php-ext-install pdo_pgsql

# Установка Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .