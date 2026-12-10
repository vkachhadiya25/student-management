
FROM php:8.2-apache

RUN docker-php-ext-install mysqli

WORKDIR /var/www/html

COPY . /var/www/html/

RUN echo "DirectoryIndex index.php" \
    >> /etc/apache2/apache2.conf

EXPOSE 10000

RUN sed -i 's/80/10000/g' \
    /etc/apache2/ports.conf

RUN sed -i 's/:80/:10000/g' \
    /etc/apache2/sites-available/000-default.conf

CMD ["apache2-foreground"]
