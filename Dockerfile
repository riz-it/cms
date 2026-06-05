# ========================================
# Stage 1: Build Assets with Node.js
# ========================================
FROM php:8.4-cli-alpine AS node_builder

WORKDIR /app

# Install Node.js and npm
RUN apk add --no-cache nodejs npm

# Copy package files
COPY src/package.json src/package-lock.json ./

# Install dependencies
RUN npm ci

# Copy the rest of the application source code
COPY src/ .

# Install PHP dependencies just so wayfinder works during build
COPY --from=composer:2.7.6 /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --no-scripts --no-plugins --ignore-platform-reqs

# Build assets
RUN npm run build

# ========================================
# Stage 2: Setup PHP Runtime with FrankenPHP
# ========================================
FROM dunglas/frankenphp:php8.4-alpine AS runtime

# Set server to HTTP only
# ENV SERVER_NAME="http://"
ENV COMPOSER_ALLOW_SUPERUSER=1

# Install necessary packages
RUN apk update --no-cache || true && \
    apk add --no-cache --force-broken-world \
    git \
    unzip \
    supervisor \
    openssh-client \
    sshpass || \
    (apk fix && apk add --no-cache git unzip supervisor openssh-client sshpass)

# Install imagemagick dependency for imagick extension
RUN apk add --no-cache imagemagick-dev imagemagick

# Install PHP extensions
RUN install-php-extensions \
    pdo_pgsql \
    pcntl \
    zip \
    xml \
    gd \
    iconv \
    intl \
    simplexml \
    xmlreader \
    zlib \
    sockets \
    imagick


# Add Composer
COPY --from=composer:2.7.6 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy Laravel core files first to leverage Docker cache
COPY src/artisan src/composer.json src/composer.lock ./
RUN composer install --prefer-dist --no-scripts --no-dev --no-autoloader \
    && rm -rf /root/.composer

# Copy PHP configuration files
COPY config/php.ini /usr/local/etc/php/php.ini

# Copy the rest of Laravel application
COPY src/ .

# Copy built assets from node_builder stage
COPY --from=node_builder /app/public/build public/build

# Optimize autoloader
RUN composer dump-autoload --no-scripts --no-dev --optimize

# Setup Laravel permissions
RUN chown -R www-data:www-data storage bootstrap/cache

# Copy Supervisor config & start script
COPY config/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY startScript.sh /usr/local/bin/startScript.sh
RUN chmod +x /usr/local/bin/startScript.sh \
    && dos2unix /usr/local/bin/startScript.sh

EXPOSE 80 443

ENTRYPOINT ["startScript.sh"]
