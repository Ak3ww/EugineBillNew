# Base: Alpine + PHP 8.3 FPM (ringan, sering lebih cocok di Windows/ARM)
FROM --platform=linux/amd64 php:8.3-fpm-alpine AS app

ARG user=euginebill
ARG uid=1000

# Dependensi + ekstensi PHP (apk = Alpine package manager)
# linux-headers dibutuhkan untuk ekstensi sockets (linux/sock_diag.h)
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    oniguruma-dev \
    libxml2-dev \
    freetype-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    linux-headers \
    freeradius-utils \
    nodejs \
    npm \
    $PHPIZE_DEPS

# Ekstensi PHP (gd butuh path include di Alpine)
RUN docker-php-ext-configure gd --with-freetype=/usr/include/ --with-jpeg=/usr/include/ \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath zip sockets gd

# Redis (pecl) - harus sebelum apk del (butuh autoconf)
RUN pecl install redis && docker-php-ext-enable redis

RUN apk del $PHPIZE_DEPS

# Composer
FROM --platform=linux/amd64 composer:latest AS composer
WORKDIR /tmp
FROM app
COPY --from=composer /usr/bin/composer /usr/bin/composer

# User & app dir
RUN adduser -u $uid -D -G www-data $user \
    && mkdir -p /home/$user/.composer && chown -R $user:www-data /home/$user

WORKDIR /var/www
COPY . /var/www
RUN mkdir -p /var/www/vendor /var/www/storage /var/www/bootstrap/cache \
    && chown -R $user:www-data /var/www

# Fix Git dubious ownership warning
USER $user
RUN git config --global --add safe.directory /var/www
USER root


RUN composer install --no-interaction --prefer-dist --optimize-autoloader

EXPOSE 9000
CMD ["php-fpm"]
