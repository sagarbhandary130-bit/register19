FROM php:8.3-apache

WORKDIR /var/www/html

COPY . /var/www/html/

RUN chmod -R 755 /var/www/html

RUN test -f /var/www/html/index.php

EXPOSE 80
