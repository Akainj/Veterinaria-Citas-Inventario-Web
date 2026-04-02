FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    git unzip curl libzip-dev zip libonig-dev nginx supervisor \
    && docker-php-ext-install pdo pdo_mysql mbstring zip pcntl

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY backend/ .

RUN composer install --no-dev --optimize-autoloader --no-scripts

RUN chown -R www-data:www-data /var/www \
    && chmod -R 775 storage bootstrap/cache
# me quiero matar
# nginx config
COPY backend/docker/nginx.conf /etc/nginx/sites-available/default

# supervisor config
COPY backend/docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

EXPOSE 10000

RUN php artisan key:generate --force

CMD ["/usr/bin/supervisord"]