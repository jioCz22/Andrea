
FROM php:8.2-apache

WORKDIR /var/www/html

COPY . /var/www/html/

RUN docker-php-ext-install mysqli pdo pdo_mysql

EXPOSE 10000

RUN sed -i 's/80/10000/g' /etc/apache2/ports.conf

RUN sed -i 's/:80>/:10000>/g' /etc/apache2/sites-available/000-default.conf

CMD ["apache2-foreground"]
