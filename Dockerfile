# Étape frontend : Node 22 est requis par la version actuelle de Vite.
FROM node:22-alpine AS frontend
WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
RUN npm run build

# Image PHP/Apache pour exécuter Laravel.
FROM php:8.4-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libsqlite3-dev \
    && docker-php-ext-install pdo_mysql pdo_sqlite mbstring zip exif pcntl bcmath gd \
    && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Par défaut, l'image est optimisée pour la production.
# Activer INSTALL_DEV_DEPENDENCIES=true uniquement pour un environnement de développement.
ARG INSTALL_DEV_DEPENDENCIES=false
RUN if [ "$INSTALL_DEV_DEPENDENCIES" = "true" ]; then \
        composer install --no-interaction --prefer-dist --optimize-autoloader; \
    else \
        composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader; \
    fi

# Récupérer les assets compilés dans l'étape frontend.
COPY --from=frontend /app/public/build ./public/build

# SQLite doit être disponible et inscriptible par Apache.
RUN mkdir -p database \
    && touch database/database.sqlite \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database

# Correction : utiliser des guillemets doubles pour développer APACHE_DOCUMENT_ROOT dans sed.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e "s!/var/www/html!$APACHE_DOCUMENT_ROOT!g" /etc/apache2/sites-available/*.conf \
    && sed -ri -e "s!/var/www/!$APACHE_DOCUMENT_ROOT/!g" /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

EXPOSE 80
