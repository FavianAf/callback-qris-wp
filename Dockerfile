FROM dunglas/frankenphp:1-php8.4

# pcntl wajib untuk Octane
RUN install-php-extensions pdo_pgsql pgsql opcache intl bcmath zip pcntl

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . /app

RUN composer install --no-dev --optimize-autoloader --no-interaction

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh