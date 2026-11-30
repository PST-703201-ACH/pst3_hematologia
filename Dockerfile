FROM php:8.3-apache

RUN apt-get update && apt-get install -y \
    libpq-dev libpng-dev libonig-dev libxml2-dev libzip-dev libicu-dev zip unzip git curl \
    && docker-php-ext-install pdo_pgsql pgsql mbstring exif pcntl bcmath gd zip intl

RUN a2enmod rewrite
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Crear carpetas obligatorias que Git suele ignorar si están vacías
RUN mkdir -p database/factories database/seeders storage/framework/sessions storage/framework/views storage/framework/cache bootstrap/cache

# Instalar dependencias sin límite de memoria
RUN COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --optimize-autoloader --no-interaction
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

CMD php artisan migrate --force && apache2-foreground
