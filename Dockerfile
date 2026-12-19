# Stage 1: Build Vite frontend assets (Tailwind CSS v4, GSAP, Lenis, self-hosted fonts)
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

RUN npm run build

# Stage 2: Install production PHP dependencies
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

# Stage 3: Production PHP 8.3 + Apache runtime
FROM php:8.3-apache

WORKDIR /var/www/html

# Install system dependencies & required PHP extensions for Laravel + MySQL + SQLite + Image uploads
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libwebp-dev \
    libfreetype6-dev \
    libsqlite3-dev \
    libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        pdo_sqlite \
        bcmath \
        exif \
        gd \
        intl \
        opcache \
        zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Configure Apache & PHP production defaults
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/99-portfolio.ini

# Copy application source, Composer vendor, and built Vite assets
COPY . /var/www/html
COPY --from=vendor /app/vendor /var/www/html/vendor
COPY --from=frontend /app/public/build /var/www/html/public/build

# Regenerate optimized package discovery & autoloader without dev dependencies
RUN php -r "file_exists('bootstrap/cache') || mkdir('bootstrap/cache', 0775, true);" \
    && mkdir -p storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        storage/app/public/projects \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/start.sh /usr/local/bin/start-portfolio
RUN sed -i 's/\r$//' /usr/local/bin/start-portfolio && chmod +x /usr/local/bin/start-portfolio

ENV PORT=8080
EXPOSE 8080

CMD ["/usr/local/bin/start-portfolio"]
