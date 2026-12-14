# syntax=docker/dockerfile:1
#
# Website Lab IR: satu image, satu container (Nginx + PHP-FPM) untuk Coolify.
# Stage "base", Composer 2, dan Node 22 sengaja sama persis dengan project portal Lab IR
# (github.com/RamaDinantiar/Information-Retrieval), jadi kedua container memakai PHP dan ekstensi yang sama
# dan layer base dipakai bersama di server. Kalau base di project portal berubah, samakan juga di sini.
# Panduan: README bagian "Deploy dengan Docker (Coolify)".

# ---------------------------------------------------------------- base: PHP 8.4 + ekstensi
FROM php:8.4-fpm-bookworm AS base

ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/

RUN apt-get update \
    && apt-get install -y --no-install-recommends nginx supervisor curl unzip \
    && rm -rf /var/lib/apt/lists/* \
    && install-php-extensions pdo_mysql redis gd zip intl bcmath pcntl opcache exif

# ---------------------------------------------------------------- vendor: dependensi PHP produksi
FROM base AS vendor
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-scripts --no-autoloader

# ---------------------------------------------------------------- assets: build Vite (Node 22)
FROM base AS assets
COPY --from=node:22-bookworm-slim /usr/local/bin/node /usr/local/bin/node
COPY --from=node:22-bookworm-slim /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -s ../lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && ln -s ../lib/node_modules/npm/bin/npx-cli.js /usr/local/bin/npx
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
COPY --from=vendor /app/vendor ./vendor
RUN composer dump-autoload --no-dev --optimize --no-scripts \
    && npm ci \
    && npm run build

# ---------------------------------------------------------------- runtime
FROM base AS runtime
WORKDIR /var/www/html

COPY docker/php.ini /usr/local/etc/php/conf.d/zz-lab-ir.ini
COPY docker/php-fpm.conf /usr/local/etc/php-fpm.d/zz-lab-ir.conf
COPY docker/nginx.conf /etc/nginx/sites-available/default
COPY docker/supervisord.conf /etc/supervisor/conf.d/lab-ir.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

COPY --chown=www-data:www-data . .
# vendor dari stage assets: sudah berisi autoloader teroptimasi (stage vendor dibuat --no-autoloader).
COPY --from=assets --chown=www-data:www-data /app/vendor ./vendor
COPY --from=assets --chown=www-data:www-data /app/public/build ./public/build

# public/storage -> storage/app/public (foto Creator/Work). Link relatif, jadi tetap benar saat
# storage/app dipasang sebagai volume.
RUN chmod +x /usr/local/bin/entrypoint.sh \
    && rm -f /etc/nginx/sites-enabled/default \
    && ln -s /etc/nginx/sites-available/default /etc/nginx/sites-enabled/default \
    && mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && rm -rf public/storage \
    && ln -s ../storage/app/public public/storage \
    && chown -R www-data:www-data storage bootstrap/cache \
    && su www-data -s /bin/sh -c 'php artisan package:discover --ansi'

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=60s --retries=3 \
    CMD curl -fsS http://127.0.0.1/up || exit 1

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/supervisord.conf"]
