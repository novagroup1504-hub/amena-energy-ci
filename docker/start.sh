#!/bin/sh
set -e

echo "==> Démarrage Amena Energy CI"

# Générer APP_KEY si absent
if [ -z "$APP_KEY" ]; then
    echo "ATTENTION: APP_KEY manquant"
fi

# Migrations
echo "==> Migrations..."
php artisan migrate --force

# Cache production
echo "==> Cache..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

chown -R www-data:www-data storage bootstrap/cache

echo "==> Démarrage des services..."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
