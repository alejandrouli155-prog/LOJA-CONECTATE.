#!/bin/sh
# Arranque de Loja Conecta en producción (Railway / cualquier contenedor).
set -e

PORT="${PORT:-8080}"

# Apache debe escuchar en el puerto que asigna la plataforma.
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
sed -ri "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Carpetas que Laravel necesita escribir en tiempo de ejecución.
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan package:discover --ansi

echo "==> Migrando la base de datos..."
php artisan migrate --force --no-interaction

echo "==> Cargando datos iniciales (usuarios y reportes de ejemplo)..."
php artisan db:seed --force --no-interaction || echo "Aviso: el sembrado inicial no se ejecutó."

php artisan optimize

echo "==> Loja Conecta disponible en el puerto ${PORT}."
exec apache2-foreground
