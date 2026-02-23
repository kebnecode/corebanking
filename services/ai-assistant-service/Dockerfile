FROM php:8.3-fpm-alpine

WORKDIR /var/www/service

COPY composer.json ./
RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
    && php composer-setup.php --install-dir=/usr/local/bin --filename=composer \
    && rm composer-setup.php \
    && composer install --no-dev --prefer-dist --no-interaction

COPY . .

EXPOSE 9000

CMD ["php-fpm"]

