#!/bin/sh

set -eu

cd /var/www/html

# The storage volume starts empty on a fresh server, so make sure Laravel's
# writable directories exist before the application boots.
mkdir -p \
    storage/app/public \
    storage/app/private \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# The storage volume may be owned by root after a bind mount on some hosts.
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

# Expose uploaded files (avatars, posters) through /storage.
if [ ! -L public/storage ]; then
    php artisan storage:link >/dev/null 2>&1 || true
fi

# Safety net when bootstrap/cache is a fresh volume.
if [ ! -f bootstrap/cache/packages.php ]; then
    php artisan package:discover --ansi
fi

exec "$@"
