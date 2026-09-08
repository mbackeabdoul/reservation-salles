FROM php:8.3-fpm

# Dépendances système nécessaires pour compiler certaines extensions PHP
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    && rm -rf /var/lib/apt/lists/*

# Extensions PHP nécessaires pour MySQL, Composer et Eloquent
RUN docker-php-ext-install pdo pdo_mysql mysqli mbstring zip intl

# Installer Composer (copié depuis l'image officielle Composer)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-interaction --optimize-autoloader

EXPOSE 9000

CMD ["php-fpm"]