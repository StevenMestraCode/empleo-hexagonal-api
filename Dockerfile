FROM serversideup/php:8.4-fpm-nginx


COPY --chown=www-data:www-data . /var/www/html/


RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader


RUN cp .env.example .env && php artisan key:generate --force


EXPOSE 8080