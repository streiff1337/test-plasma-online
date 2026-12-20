FROM php:8.3-fpm-alpine AS php
WORKDIR /var/www/html
RUN docker-php-ext-install pdo_mysql
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY backend/composer.json backend/composer.lock ./

FROM php AS tests
RUN apk add --no-cache poppler-utils
RUN composer install --prefer-dist --no-scripts --no-autoloader --no-interaction --no-progress
COPY backend/ .
RUN composer dump-autoload --optimize
CMD ["composer", "test"]

FROM php AS api
RUN composer install --no-dev --prefer-dist --no-scripts --no-autoloader --no-interaction --no-progress
COPY backend/app app
COPY backend/bootstrap bootstrap
COPY backend/config config
COPY backend/database database
COPY backend/public public
COPY backend/resources resources
COPY backend/routes routes
COPY backend/artisan .
COPY docker/start-api.sh /usr/local/bin/start-api
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && mkdir -p /var/lib/zveno \
    && composer dump-autoload --no-dev --optimize \
    && chown -R www-data:www-data storage bootstrap/cache /var/lib/zveno \
    && chmod +x /usr/local/bin/start-api
USER www-data
CMD ["start-api"]

FROM node:22-alpine AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm ci --no-audit --no-fund
COPY index.html tsconfig.json vite.config.ts ./
COPY src src
COPY public public
RUN npm run build

FROM caddy:2-alpine AS web
COPY docker/Caddyfile /etc/caddy/Caddyfile
COPY --from=frontend /app/dist /srv
