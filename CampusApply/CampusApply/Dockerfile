FROM php:8.3-apache
COPY index.php submit.php style.css script.js /var/www/html/
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf && sed -i 's/\*:80/*:10000/' /etc/apache2/sites-available/000-default.conf
EXPOSE 10000
