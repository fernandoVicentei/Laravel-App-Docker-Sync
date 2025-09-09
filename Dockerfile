# Usa la imagen oficial de PHP con FPM y Alpine (ligera)
FROM php:8.2-fpm-alpine

# Argumentos para personalizar (opcional)
ARG user=laravel
ARG uid=1000

# Instalar dependencias del sistema y extensiones de PHP CRÍTICAS para Laravel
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

# Instalar Composer globalmente
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Crear un usuario del sistema para ejecutar comandos de Composer y Artisan
RUN adduser -G www-data -u ${uid} -D ${user}

# Establecer el directorio de trabajo
WORKDIR /var/www/html

# Copiar los archivos de la aplicación (el .dockerignore es importante)
COPY . .

COPY .env.docker .env

# Cambiar el ownership de /var/www/html al usuario laravel
RUN chown -R ${user}:www-data /var/www/html

# Cambiar al usuario no-root para mayor seguridad
USER ${user}

# Exponer el puerto 9000 (puerto por defecto de PHP-FPM)
EXPOSE 9000

# El comando para ejecutar PHP-FPM ya está definido en la imagen base
# Se puede omitir el CMD, pero lo dejo por claridad.
CMD ["php-fpm"]