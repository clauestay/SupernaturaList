#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Bind Apache to the port provided by Render
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/" /etc/apache2/sites-available/000-default.conf

# Ensure writable storage & cache directories
mkdir -p storage/framework/{sessions,views,cache/data} storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Ensure public storage symlink exists
php artisan storage:link || true

# Run database migrations if DB connection is configured
if [ -n "${DB_URL:-}" ] || [ -n "${DB_HOST:-}" ] || [ "${DB_CONNECTION:-}" = "sqlite" ]; then
    php artisan migrate --force
    if [ "${SEED_DATABASE:-false}" = "true" ]; then
        php artisan db:seed --force
    fi
fi

# Cache config, routes, and views for production performance
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
