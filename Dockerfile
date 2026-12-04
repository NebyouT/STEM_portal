# ---------------------------------------------------------------------------
# DDU Summer Bootcamp portal + Code Arena (C++ games with a real g++ compiler)
# One image for every host: Vercel (Container Runtime, see vercel.json),
# Render (render.yaml), or as a stand-alone C++ runner (ARENA_RUNNER_TOKEN).
# ---------------------------------------------------------------------------

# 1) PHP dependencies ---------------------------------------------------------
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist \
        --no-interaction --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts

# 2) Front-end assets (Vite + Tailwind + CodeMirror) ---------------------------
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js tailwind.config.js postcss.config.js ./
COPY resources ./resources
COPY --from=vendor /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views
RUN npm run build

# 3) Runtime: Apache + PHP 8.3 + g++ ------------------------------------------
FROM php:8.3-apache-bookworm

RUN apt-get update \
 && apt-get install -y --no-install-recommends \
        g++ sudo util-linux coreutils \
        libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev libpq-dev libicu-dev unzip \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j"$(nproc)" pdo_mysql pdo_pgsql zip gd bcmath intl opcache \
 && a2enmod rewrite headers \
 && rm -rf /var/lib/apt/lists/*

# Unprivileged user that runs every student program
RUN useradd --system --no-create-home --shell /usr/sbin/nologin sandbox

COPY docker/arena-sandbox.sh /usr/local/bin/arena-sandbox
COPY docker/sudoers-arena /etc/sudoers.d/arena
COPY docker/build-pch.sh /usr/local/bin/build-pch
COPY docker/start.sh /usr/local/bin/start-container
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-app.ini
COPY resources/arena/compat /opt/arena-compat

RUN chmod 0755 /usr/local/bin/arena-sandbox /usr/local/bin/build-pch /usr/local/bin/start-container \
 && chmod 0440 /etc/sudoers.d/arena \
 && chmod -R a+rX /opt/arena-compat \
 && sed -i 's/^Listen 80$/Listen ${PORT}/' /etc/apache2/ports.conf \
 && /usr/local/bin/build-pch

# PORT: Vercel sends traffic to port 80 by default; Render sets PORT=10000 itself.
ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    QUEUE_CONNECTION=sync \
    ARENA_SANDBOX=auto \
    ARENA_COMPAT_DIR=/opt/arena-compat \
    ARENA_WORK_DIR=/tmp/arena

WORKDIR /var/www/html
COPY --from=vendor /app /var/www/html
COPY --from=assets /app/public/build /var/www/html/public/build

# App files: readable by Apache (group www-data), hidden from the sandbox user.
RUN php artisan package:discover --ansi \
 && chown -R root:www-data /var/www/html \
 && chmod -R g+rX,o-rwx /var/www/html \
 && chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R ug+rwX,o-rwx storage bootstrap/cache

EXPOSE 80
CMD ["/usr/local/bin/start-container"]
