FROM php:8.2-fpm

# Install Nginx and PHP extension dependencies (gd, pdo_mysql, zip, opcache)
RUN apt-get update && apt-get install -y --no-install-recommends \
    nginx \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libzip-dev \
    unzip \
    git \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo pdo_mysql zip opcache \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Configure Nginx & PHP-FPM (drop-in on port 8002)
RUN rm -f /etc/nginx/sites-enabled/default /etc/nginx/conf.d/default.conf
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY docker/php/production.ini /usr/local/etc/php/conf.d/99-production.ini
COPY docker/php/www.conf /usr/local/etc/php-fpm.d/zz-siedom.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && nginx -t

WORKDIR /var/www/html

COPY . .

# Install Laravel dependencies (production-optimized)
RUN composer install --no-interaction --prefer-dist --optimize-autoloader --no-scripts

EXPOSE 8002

CMD ["/usr/local/bin/entrypoint.sh"]
