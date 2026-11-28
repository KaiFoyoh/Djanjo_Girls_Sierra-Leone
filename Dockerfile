FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY . .

RUN mkdir -p data/photos \
    && chown -R www-data:www-data data \
    && chmod -R 750 data

RUN printf '<Directory /var/www/html/data>\nRequire all denied\n</Directory>\n' \
    > /etc/apache2/conf-available/protect-data.conf \
    && a2enconf protect-data

EXPOSE 80

CMD ["apache2-foreground"]

