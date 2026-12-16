#!/bin/sh
set -e

# Volume storage yang baru dibuat bisa kosong
mkdir -p storage/framework/cache/data storage/framework/sessions \
         storage/framework/views storage/logs

# Cache config, route, view saat container start (env sudah tersedia)
php artisan optimize

# exec: supaya Octane menerima sinyal stop dengan benar
exec php artisan octane:frankenphp \
  --host="${SERVER_NAME}" \
  --port=443 \
  --https \
  --http-redirect \
  --workers="${OCTANE_WORKERS:-auto}"