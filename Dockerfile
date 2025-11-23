FROM php:8.2-apache

# Installation des extensions PHP nécessaires à Symfony
RUN apt-get update && apt-get install -y \
    git unzip libicu-dev libzip-dev \
    && docker-php-ext-install intl pdo pdo_mysql zip

# Active mod_rewrite (important pour Apache + Symfony)
RUN a2enmod rewrite

# Définit le dossier contenant ton projet Symfony
WORKDIR /var/www/html

# Copier uniquement composer.json pour accélérer les builds
COPY composer.json composer.lock /var/www/html/

# Installer Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN composer install --no-scripts --no-autoloader

# Copier tout le projet
COPY . /var/www/html/

RUN composer dump-autoload --optimize

EXPOSE 80