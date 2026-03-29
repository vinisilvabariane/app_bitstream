FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql

COPY docker/apache/uploads.ini /usr/local/etc/php/conf.d/uploads.ini
COPY docker/apache/index.php /var/www/html/index.php

RUN a2enmod rewrite

WORKDIR /var/www/html/app_bitstream
