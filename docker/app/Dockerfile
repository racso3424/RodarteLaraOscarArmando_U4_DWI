# =============================================================
#  SERVIDOR DE APLICACIONES - Laravel 12 + PHP 8.3 + Apache
# =============================================================

# ---------- Etapa 1: dependencias de Composer ----------
FROM composer:2 AS vendor
WORKDIR /app
COPY src/composer.json src/composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist \
        --no-interaction --ignore-platform-reqs
COPY src/ ./
RUN composer dump-autoload --optimize --no-dev --no-scripts

# ---------- Etapa 2: imagen final ----------
FROM php:8.3-apache

# Extensiones de PHP necesarias para Laravel + MySQL
RUN apt-get update \
 && apt-get install -y --no-install-recommends libzip-dev libicu-dev unzip \
 && docker-php-ext-install pdo_mysql zip intl opcache bcmath \
 && a2enmod rewrite headers remoteip \
 && apt-get clean && rm -rf /var/lib/apt/lists/*

# Configuración de Apache y PHP
COPY docker/app/vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/app/php.ini    /usr/local/etc/php/conf.d/zz-app.ini

WORKDIR /var/www/html
COPY --from=vendor --chown=www-data:www-data /app /var/www/html

RUN php artisan package:discover --ansi \
 && chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R 775 storage bootstrap/cache

COPY docker/app/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80
HEALTHCHECK --interval=15s --timeout=5s --start-period=30s --retries=5 \
    CMD curl -fs http://localhost/up || exit 1

ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
