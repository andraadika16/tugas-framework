#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Update Apache to listen on Render's assigned PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure required Laravel writable directories exist
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache \
         database

# Prepare SQLite file when using sqlite connection
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_PATH="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    touch "$DB_PATH"
    chown www-data:www-data "$DB_PATH"
fi

chown -R www-data:www-data storage bootstrap/cache database

# Run database migrations
php artisan migrate --force

# Seed initial demo data only if users table is empty (prevents duplicates on restarts)
USER_COUNT=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | tr -d '[:space:]' || echo "0")
if [ "$USER_COUNT" = "0" ] || [ "${FORCE_SEED:-false}" = "true" ]; then
    php artisan db:seed --force
fi

# Cache config, routes, and views for better performance
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start Apache in foreground
exec apache2-foreground
