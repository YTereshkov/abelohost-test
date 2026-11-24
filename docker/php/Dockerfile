FROM php:8.3-apache

WORKDIR /var/www/html

RUN --network=none sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|' /etc/apache2/sites-available/000-default.conf