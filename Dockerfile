FROM php:8.4-apache

RUN docker-php-ext-install pdo_mysql \
    && sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf \
    && printf '%s\n' 'ServerName localhost' > /etc/apache2/conf-enabled/servername.conf \
    && printf '%s\n' 'expose_php = Off' 'display_errors = Off' 'log_errors = On' 'session.use_strict_mode = 1' > /usr/local/etc/php/conf.d/app.ini

COPY src /var/www/html/src
COPY public /var/www/html/public
