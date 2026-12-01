FROM serversideup/php:8.4-fpm-nginx


COPY --chown=www-data:www-data . /var/www/html/


RUN mkdir -p /var/www/html/storage/logs /var/www/html/bootstrap/cache && \
    chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader


RUN cp .env.example .env


EXPOSE 8080