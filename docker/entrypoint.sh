#!/usr/bin/env bash
set -e

cd /var/www/html

# Ensure .env exists (container-friendly defaults)
if [ ! -f .env ]; then
  if [ -f .env.example ]; then
    cp .env.example .env
    echo "[entrypoint] .env created from .env.example"
  else
    echo "[entrypoint] WARNING: no .env or .env.example found"
  fi
fi

# Install composer deps if vendor is missing (e.g. clean clone with bind mount)
if [ ! -f vendor/autoload.php ]; then
  echo "[entrypoint] vendor/ missing, running composer install..."
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# Generate APP_KEY if missing/empty
if [ -f .env ] && ! grep -qE '^APP_KEY=base64:.+' .env; then
  php artisan key:generate --force --ansi || true
  echo "[entrypoint] APP_KEY generated"
fi

# Wait for DB when using mysql/mariadb
DB_CONNECTION="${DB_CONNECTION:-mysql}"
if [ "$DB_CONNECTION" = "mysql" ] || [ "$DB_CONNECTION" = "mariadb" ]; then
  DB_HOST="${DB_HOST:-db}"
  DB_PORT="${DB_PORT:-3306}"
  echo "[entrypoint] Waiting for database at ${DB_HOST}:${DB_PORT}..."
  for i in $(seq 1 60); do
    if php -r "try { new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . (getenv('DB_PORT') ?: '3306'), getenv('DB_USERNAME'), getenv('DB_PASSWORD')); echo 'ok'; } catch (Throwable \$e) { exit(1); }" >/dev/null 2>&1; then
      echo "[entrypoint] Database is ready."
      break
    fi
    sleep 2
    if [ "$i" = "60" ]; then
      echo "[entrypoint] WARNING: database not reachable after timeout, continuing anyway."
    fi
  done
fi

# Storage/cache dirs & permissions (volume/bind-mount safe)
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true

# Migrations (safe to re-run)
php artisan package:discover --ansi || true
php artisan migrate --force --ansi || echo "[entrypoint] migrate failed (continuing)"

# Cache only in non-local environments (avoids stale config/routes during dev)
if [ "${APP_ENV:-local}" != "local" ]; then
  php artisan config:cache --ansi || true
  php artisan route:cache --ansi || true
  php artisan view:cache --ansi || true
else
  php artisan optimize:clear --ansi || true
fi

# Optional seed on first boot: set RUN_SEED=true
if [ "${RUN_SEED:-false}" = "true" ]; then
  php artisan db:seed --force --ansi || echo "[entrypoint] seed failed (continuing)"
fi

echo "[entrypoint] Starting: $*"
exec "$@"
