FROM php:8.4-apache
# Instala la extensión pdo_mysql para conectar con MariaDB
RUN docker-php-ext-install pdo_mysql
# Instala Xdebug
RUN apt-get update && apt-get install -y --no-install-recommends \
    autoconf \
    gcc \
    make \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && apt-get purge -y --auto-remove autoconf gcc make \
    && rm -rf /var/lib/apt/lists/*
# Configuración de Xdebug
RUN printf 'xdebug.mode=debug\nxdebug.client_host=host.docker.internal\nxdebug.client_port=9003\nxdebug.start_with_request=yes\n' \
    > /usr/local/etc/php/conf.d/xdebug.ini