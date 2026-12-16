
# ==========================================
# ETAPE 1 : Compilation CSS et JavaScript
# ==========================================
FROM node:22-bookworm-slim AS frontend

WORKDIR /var/www/html

COPY package*.json ./

RUN npm install

COPY . .

RUN npm run build


# ==========================================
# ETAPE 2 : Application Laravel avec PHP
# ==========================================
FROM php:8.4-apache

# Installer les extensions PHP nécessaires
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libjpeg62-turbo-dev \
    libfreetype6-dev libonig-dev libsqlite3-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_sqlite mbstring bcmath exif gd zip \
    && rm -rf /var/lib/apt/lists/*

# Installer Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Configurer Apache pour Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN a2enmod rewrite \
    && sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
       /etc/apache2/sites-available/*.conf \
       /etc/apache2/apache2.conf \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' \
       /etc/apache2/apache2.conf \
    && sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/:80>/:10000>/' /etc/apache2/sites-available/000-default.conf

# Copier le projet
WORKDIR /var/www/html

COPY . .

# Récupérer les fichiers compilés
COPY --from=frontend /var/www/html/public/build ./public/build

# Installer les dépendances Laravel
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Préparer les permissions

# Créer les dossiers nécessaires au fonctionnement de Laravel
RUN mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/testing \
    storage/logs \
    bootstrap/cache

# Préparer les permissions
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 10000

CMD ["apache2-foreground"]
