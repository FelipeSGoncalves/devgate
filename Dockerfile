FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY docker/php.ini "$PHP_INI_DIR/conf.d/devgate.ini"
COPY docker/apache.conf /etc/apache2/conf-enabled/devgate.conf

COPY . /var/www/html/

# O site só precisa gravar na pasta de uploads
RUN chown -R www-data:www-data /var/www/html/App/assets/data
