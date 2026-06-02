#!/bin/bash
set -e

# Install PHP dependencies if vendor is missing (e.g. fresh clone)
if [ ! -d vendor ]; then
    composer install --ignore-platform-reqs --no-interaction --no-progress
fi

# Build JS assets if node_modules is empty (named volume, fresh start)
if [ ! -d node_modules/.bin ]; then
    npm install --no-audit
    npm run dev
fi

# Ensure storage and cache dirs are writable by Apache
chown -R www-data:www-data storage bootstrap/cache

# Auto-generate APP_KEY on first run if .env exists but key is blank
if [ -f .env ] && ! grep -q '^APP_KEY=.\+' .env; then
    php artisan key:generate
fi

exec "$@"
