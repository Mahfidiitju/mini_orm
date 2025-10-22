FROM php:8.2-fpm-alpine

# install system deps
RUN apk add --no-cache \
    bash \
    shadow \
    oniguruma-dev \
    libzip-dev \
    zip \
    unzip \
    icu-dev \
    autoconf \
    gcc \
    make \
    g++ \
    sqlite-dev \
    mysql-client \
    && docker-php-ext-install pdo pdo_mysql bcmath mbstring zip intl

# composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html


EXPOSE 9000
CMD ["php-fpm"]