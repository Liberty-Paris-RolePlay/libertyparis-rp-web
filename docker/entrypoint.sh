#!/bin/sh
set -eu

mkdir -p storage/app/public
chown www-data:www-data storage/app storage/app/public

exec docker-php-entrypoint "$@"
