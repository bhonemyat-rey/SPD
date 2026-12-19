#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-8080}"

# Bind Apache dynamically to Railway's assigned PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure Laravel writable directories exist
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         storage/app/public/projects \
         bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

# Ensure public storage symlink exists (used when PORTFOLIO_MEDIA_DISK=public)
php artisan storage:link --force >/dev/null 2>&1 || true

# Run database migrations safely on startup when enabled (default: true)
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

# Refresh Laravel production caches with runtime environment variables
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
