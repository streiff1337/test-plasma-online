#!/bin/sh
set -eu

if [ -z "${APP_KEY:-}" ]; then
    key=/var/lib/zveno/app.key
    if [ ! -s "$key" ]; then
        (umask 077 && php artisan key:generate --show > "$key")
    fi
    export APP_KEY="$(cat "$key")"
fi

php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction
exec php-fpm -F
