# Image de déploiement (Render, Railway, Fly.io…) : PHP 8.3 + SQLite
FROM php:8.3-cli
RUN apt-get update && apt-get install -y --no-install-recommends git unzip libsqlite3-dev libzip-dev \
    && docker-php-ext-install pdo_sqlite zip && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN mkdir -p storage/framework/views storage/framework/cache/data storage/framework/sessions storage/logs bootstrap/cache
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && cp -n .env.example .env && php artisan key:generate --force \
    && sed -i 's/^APP_ENV=.*/APP_ENV=production/; s/^APP_DEBUG=.*/APP_DEBUG=false/' .env
ENV PORT=10000
CMD touch database/database.sqlite && php artisan migrate --force --seed && php artisan storage:link \
    && php artisan config:cache && php artisan view:cache \
    && php -S 0.0.0.0:${PORT} -t public
