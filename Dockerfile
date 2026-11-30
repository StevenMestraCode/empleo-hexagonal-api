
FROM serversideup/php:8.4-fpm-nginx


COPY . /var/www/html/

RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader


RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache


EXPOSE 8080