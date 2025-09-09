
FROM php:8.2-fpm-alpine

ARG user=laravel
ARG uid=1000

RUN apk add --no-cache \
    linux-headers \
    zip \
    unzip \
    libzip-dev \
    libpng-dev \
    libxml2-dev \
    oniguruma-dev \
    freetype-dev \
    libjpeg-turbo-dev \
    $PHPIZE_DEPS \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath zip opcache xml

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN adduser -G www-data -u ${uid} -D ${user}

WORKDIR /var/www/html

COPY . .

COPY .env.docker .env

RUN chown -R ${user}:www-data /var/www/html

USER ${user}

EXPOSE 9000

CMD ["php-fpm"]