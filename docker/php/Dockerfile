ARG PHP_VERSION=8.2
FROM php:${PHP_VERSION}-apache

# Enable Apache Rewrite
RUN a2enmod rewrite

# Install PHP Extensions
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Set working directory
WORKDIR /var/www/html
