FROM php:8.5-apache

# Extensions PHP nécessaires
RUN apt-get update && apt-get install -y unzip libzip-dev libpng-dev \
    && docker-php-ext-install pdo pdo_mysql zip gd \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Activer mod_rewrite
RUN a2enmod rewrite

# Dire à Apache que le DocumentRoot est /public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# Mettre à jour toutes les configs Apache
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
  /etc/apache2/sites-available/*.conf \
  /etc/apache2/apache2.conf \
  /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

# Copier le projet
COPY . /var/www/html

# Installer les dépendances PHP
RUN composer install --no-dev --no-interaction --optimize-autoloader

# Copier la configuration Apache personnalisée
COPY apache.conf /etc/apache2/conf-available/rewrite.conf
RUN a2enconf rewrite


# Droits corrects
RUN chown -R www-data:www-data /var/www/html
