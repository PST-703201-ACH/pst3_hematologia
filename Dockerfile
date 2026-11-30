FROM php:8.3-apache

# Instalar extensiones de PHP para Laravel, PostgreSQL y paquetes comunes (Excel, PDF, Zip)
RUN apt-get update && apt-get install -y \
    libpq-dev libpng-dev libonig-dev libxml2-dev libzip-dev libicu-dev zip unzip git curl \
    && docker-php-ext-install pdo_pgsql pgsql mbstring exif pcntl bcmath gd zip intl

# Habilitar mod_rewrite de Apache y apuntar a /public
RUN a2enmod rewrite
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Instalar dependencias y dar permisos a storage
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Ejecutar migraciones y arrancar Apache
CMD php artisan migrate --force && apache2-foreground
