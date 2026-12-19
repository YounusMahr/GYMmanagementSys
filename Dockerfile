# ==============================================================================
# OmniPulse OS (Laravel) - Multi-Stage Production Dockerfile
# ==============================================================================
# Stage 1: Install PHP dependencies with Composer
# Stage 2: Build frontend assets with Node.js (Vite)
# Stage 3: Lightweight PHP-FPM Alpine runtime with OPcache & non-root user
# ==============================================================================

# ------------------------------------------------------------------------------
# STAGE 1: Composer Dependencies
# ------------------------------------------------------------------------------
FROM composer:2 AS vendor

WORKDIR /app

# Copy only composer files first to leverage Docker layer caching
COPY composer.json composer.lock ./

# Install production dependencies without dev packages, scripts, or interaction
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-autoloader \
    --prefer-dist \
    --no-interaction

# Copy application source and generate optimized autoloader
COPY . .
RUN composer dump-autoload --optimize --no-dev


# ------------------------------------------------------------------------------
# STAGE 2: Frontend Asset Build (Node.js / Vite)
# ------------------------------------------------------------------------------
FROM node:20-alpine AS assets

WORKDIR /app

# Copy package manifests first for better layer caching
COPY package.json package-lock.json* ./

# Install dependencies and compile production assets
RUN if [ -f package-lock.json ]; then npm ci; else npm install; fi
COPY . .
RUN npm run build


# ------------------------------------------------------------------------------
# STAGE 3: Production PHP-FPM Runtime
# ------------------------------------------------------------------------------
FROM php:8.2-fpm-alpine AS production

# Install system dependencies & PHP extensions required by Laravel
RUN apk add --no-cache \
    bash \
    curl \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    oniguruma-dev \
    icu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        opcache \
    && rm -rf /var/cache/apk/*

# Configure PHP OPcache for high performance in production
RUN { \
    echo 'opcache.enable=1'; \
    echo 'opcache.memory_consumption=256'; \
    echo 'opcache.interned_strings_buffer=16'; \
    echo 'opcache.max_accelerated_files=20000'; \
    echo 'opcache.validate_timestamps=0'; \
    echo 'opcache.fast_shutdown=1'; \
    } > /usr/local/etc/php/conf.d/opcache.ini

# Set working directory
WORKDIR /var/www/html

# Copy application code from Stage 1 (includes optimized vendor/)
COPY --from=vendor /app /var/www/html

# Copy compiled frontend assets from Stage 2
COPY --from=assets /app/public/build /var/www/html/public/build

# Ensure storage and cache directories exist and have proper permissions
RUN mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Switch to non-root user for security best practice
USER www-data

# Expose PHP-FPM port
EXPOSE 9000

CMD ["php-fpm"]
