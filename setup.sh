#!/usr/bin/env bash
# Setup lokal SIMPASAR. Prasyarat: PHP 8.3+, Composer, MariaDB 10.6+ (database "simpasar" sudah dibuat).
set -e
composer install
[ -f .env ] || cp .env.example .env
php artisan key:generate
# Spatie Permission: publikasikan migrasi tabel roles/permissions SEBELUM migrate.
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider" --no-interaction
php artisan migrate --seed
php artisan storage:link || true
echo "Selesai. Jalankan: php artisan serve   |  login: superadmin@simpasar.test / (SEED_PASSWORD di .env)"
echo "Demo (APP_ENV=local): admin@simpasar.test"
