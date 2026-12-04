#!/bin/sh
set -e

# Default to 80 if PORT is not set
PORT=${PORT:-80}

if [ -z "$DB_CONNECTION" ]; then
    if [ -n "$DATABASE_URL" ]; then
        echo "WARNING: DB_CONNECTION missing, but DATABASE_URL found. Defaulting to 'pgsql'."
        export DB_CONNECTION=pgsql
        export DB_URL="$DATABASE_URL"
    else
        echo "WARNING: DB_CONNECTION variable is missing and no DATABASE_URL found!"
        # We continue, as the user might be debugging unrelated issues, but this will likely fail later if DB is needed.
    fi
fi

echo "Configuring Apache to listen on port $PORT..."

# 1. Fix "Could not reliably determine the server's fully qualified domain name"
echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Listen on the interface and port assigned by the hosting platform.
echo "Listen 0.0.0.0:$PORT" > /etc/apache2/ports.conf

# Update the Apache virtual host to use the platform-assigned port.
sed -i "s/<VirtualHost \*:[0-9]\{1,\}>/<VirtualHost *:$PORT>/g" /etc/apache2/sites-available/000-default.conf

# Verify Configuration changes in logs
echo "--- APACHE CONFIG CHECK ---"
echo ">> /etc/apache2/ports.conf:"
cat /etc/apache2/ports.conf
echo ">> /etc/apache2/sites-available/000-default.conf ("VirtualHost" line):"
grep "VirtualHost" /etc/apache2/sites-available/000-default.conf
echo "--- END CONFIG CHECK ---"

# Run system requirements
echo "Fixing permissions..."
# Ensure log file exists and has correct permissions
touch /var/www/html/storage/logs/laravel.log
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

echo "Linking storage..."
php artisan storage:link --force

# Free Render web services do not support pre-deploy commands. Run idempotent
# Laravel migrations at startup, using Neon’s direct URL when configured so
# schema changes do not go through the pooled connection.
if [ -n "$DB_MIGRATION_URL" ]; then
    echo "Applying database migrations through Neon direct connection..."
    DB_URL="$DB_MIGRATION_URL" php artisan migrate --force
else
    echo "Applying database migrations through the configured database URL..."
    php artisan migrate --force
fi

echo "Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start Apache
echo "Starting Apache..."
# Fix for "More than one MPM loaded" error
echo "Ensuring only mpm_prefork is enabled..."
a2dismod -f mpm_event || true
a2dismod -f mpm_worker || true
a2enmod mpm_prefork || true

exec apache2-foreground
