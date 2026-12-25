#!/bin/sh
set -eu

mkdir -p storage/app/public
chown www-data:www-data storage/app storage/app/public

if printf '%s' "${INDEXNOW_KEY:-}" | grep -Eq '^[0-9a-f]{32}$' && [ "${#INDEXNOW_KEY}" -eq 32 ]; then
    printf '%s' "$INDEXNOW_KEY" > public/indexnow-key.txt
else
    rm -f public/indexnow-key.txt
fi

exec docker-php-entrypoint "$@"
