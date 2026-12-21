FROM php:8.4-apache

# Install dependencies sistem & Node.js untuk build Vite
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev libxml2-dev \
    nodejs npm \
    && docker-php-ext-install mbstring xml zip gd bcmath \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Arahkan DocumentRoot Apache ke folder /public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

# Copy seluruh source code proyek
COPY . .

# Install dependency PHP (production) & build aset frontend
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && npm ci && npm run build

# Atur hak akses folder storage & cache Laravel
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 80

# Jalankan cache Laravel saat startup lalu nyalakan Apache
CMD php artisan config:cache && php artisan route:cache && php artisan view:cache && apache2-foreground
