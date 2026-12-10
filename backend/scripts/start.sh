#!/usr/bin/env bash
set -euo pipefail

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/app/public storage/logs bootstrap/cache database

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
  unset DB_URL || true
  DB_FILE="${DB_DATABASE:-/app/database/database.sqlite}"
  case "$DB_FILE" in
    /*|*.sqlite|*.db) ;;
    *) DB_FILE="/app/database/database.sqlite" ;;
  esac
  export DB_DATABASE="$DB_FILE"
  mkdir -p "$(dirname "$DB_FILE")"
  touch "$DB_FILE"
fi

php artisan config:clear || true
php artisan migrate --force
php artisan storage:link || true

if [ "${SEED_ON_DEPLOY:-false}" = "true" ]; then
  php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "[start.sh] Starting Laravel on 0.0.0.0:${PORT:-8080} (DB=${DB_CONNECTION:-sqlite})"
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
