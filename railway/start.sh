#!/bin/sh
set -eu

PORT="${PORT:-8080}"

case "$PORT" in
    ''|*[!0-9]*)
        echo "PORT must be a numeric TCP port." >&2
        exit 1
        ;;
esac

mkdir -p \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

if [ ! -e public/storage ]; then
    ln -s ../storage/app/public public/storage
fi

sh railway/init-app.sh

exec php artisan serve --host=0.0.0.0 --port="$PORT"
