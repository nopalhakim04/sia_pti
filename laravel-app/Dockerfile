FROM php:8.3-fpm

# Install dependensi sistem, ekstensi PostgreSQL, dan Node.js (untuk Vite build)
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libzip-dev \
    git \
    unzip \
    zip \
    curl \
    && docker-php-ext-install pdo_pgsql pgsql zip \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .

EXPOSE 9000