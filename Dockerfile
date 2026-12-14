FROM php:8.4-apache
# Instala la extensión pdo_mysql para conectar con MariaDB
RUN docker-php-ext-install pdo_mysql