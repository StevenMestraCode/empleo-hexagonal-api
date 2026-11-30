FROM serversideup/php:8.4-fpm-nginx


COPY --chown=www-data:www-data . /var/www/html/


RUN mkdir -p /var/www/html/storage/logs /var/www/html/bootstrap/cache && \
    chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache


RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader


RUN cp .env.example .env


RUN chmod +x scripts/00-laravel-deploy.sh && \
    cp scripts/00-laravel-deploy.sh /etc/entrypoint.d/

EXPOSE 8080