#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Configure Apache to listen on Railway's dynamic $PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure mounted Railway Volume (storage/app/public) exists and is writable by www-data
mkdir -p storage/app/public/avatars storage/app/public/products storage/app/public/qris storage/app/public/production
chown -R www-data:www-data storage/app/public || true
chmod -R 775 storage/app/public || true

# Ensure public/storage symlink and Filament assets
php artisan storage:link --force || true
php artisan filament:assets || true

# Run migrations (and seed demo data only if users table is empty)
if php artisan migrate --force; then
    USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();" 2>/dev/null || echo "1")
    if [ "$USER_COUNT" = "0" ]; then
        php artisan db:seed --force || true
    fi
    # Ensure 12 demo products have photos attached (idempotent)
    php artisan db:seed --class=ProductDemoImageSeeder --force || true
fi

php artisan optimize:clear || true
php artisan config:cache || true

exec apache2-foreground
