
FROM php:8.2-apache

WORKDIR /var/www/html

COPY . /var/www/html/

# Extensiones PHP
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Configurar Apache para Render
RUN sed -i 's/^Listen 80$/Listen 10000/' /etc/apache2/ports.conf

RUN sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' \
    /etc/apache2/sites-available/000-default.conf

# Priorizar index.php como página principal
RUN echo 'DirectoryIndex index.php index.html' \
    > /etc/apache2/conf-available/index-php.conf \
    && a2enconf index-php

EXPOSE 10000

CMD ["apache2-foreground"]
