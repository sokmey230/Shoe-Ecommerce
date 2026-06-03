FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev

RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip

# Install Redis extension
RUN pecl install redis && docker-php-ext-enable redis

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

RUN rm -rf /var/www/* && \
    composer create-project laravel/laravel . --prefer-dist --no-interaction

RUN sed -i 's/DB_CONNECTION=sqlite/DB_CONNECTION=mysql/' /var/www/.env && \
    sed -i 's/# DB_HOST=127.0.0.1/DB_HOST=mysql/' /var/www/.env && \
    sed -i 's/# DB_PORT=3306/DB_PORT=3306/' /var/www/.env && \
    sed -i 's/# DB_DATABASE=laravel/DB_DATABASE=shoe_ecommerce/' /var/www/.env && \
    sed -i 's/# DB_USERNAME=root/DB_USERNAME=sneakpeak/' /var/www/.env && \
    sed -i 's/# DB_PASSWORD=/DB_PASSWORD=secret/' /var/www/.env && \
    sed -i 's/SESSION_DRIVER=database/SESSION_DRIVER=redis/' /var/www/.env && \
    sed -i 's/CACHE_STORE=database/CACHE_STORE=redis/' /var/www/.env && \
    sed -i 's/REDIS_HOST=127.0.0.1/REDIS_HOST=redis/' /var/www/.env && \
    php artisan key:generate && \
    chmod -R 777 /var/www/storage /var/www/bootstrap/cache

RUN mkdir -p /var/www/public/uploads && chown -R www-data:www-data /var/www/public/uploads

EXPOSE 9000
CMD ["php-fpm"]