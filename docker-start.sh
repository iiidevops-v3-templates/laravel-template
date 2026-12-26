#!/bin/sh
set -e

# An empty volume or tmpfs has none of these
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views

if [ -z "$APP_KEY" ]; then
    echo "APP_KEY is not set: using a new key. Sessions end when the container restarts." >&2
    APP_KEY=$(php artisan key:generate --show --no-ansi)
    export APP_KEY
fi

exec frankenphp run --config /etc/frankenphp/Caddyfile
