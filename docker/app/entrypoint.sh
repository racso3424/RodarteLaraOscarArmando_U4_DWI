#!/bin/sh
set -e
cd /var/www/html

# Apache usa HOSTNAME (PassEnv) para la cabecera X-Served-By
export HOSTNAME="$(hostname)"

# 1) Esperar a que el servidor de base de datos acepte conexiones
echo "[${HOSTNAME}] Esperando a MySQL en ${DB_HOST}:${DB_PORT}..."
until php -r "try { new PDO('mysql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_DATABASE'), getenv('DB_USERNAME'), getenv('DB_PASSWORD')); exit(0);} catch (Exception \$e) { exit(1);} "; do
    sleep 2
done
echo "[${HOSTNAME}] MySQL disponible."

# 2) Sólo UN nodo ejecuta migraciones/seeders (evita condiciones de carrera)
if [ "${RUN_MIGRATIONS}" = "true" ]; then
    php artisan migrate --force
    php artisan db:seed --force
fi

# 3) Optimizaciones de producción
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
