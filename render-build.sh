#!/usr/bin/env bash
# exit on error
set -o errexit

echo "=== Installing PHP dependencies ==="
composer install --no-dev --optimize-autoloader --no-interaction

echo "=== Installing Node dependencies ==="
npm ci

echo "=== Building frontend assets ==="
npm run build

echo "=== Setting up environment ==="
cp .env.example .env
php artisan key:generate --force

echo "=== Configuring SQLite database ==="
mkdir -p /var/data
touch /var/data/database.sqlite

echo "=== Running database migrations ==="
php artisan migrate --force

echo "=== Seeding database ==="
php artisan db:seed --force

echo "=== Optimizing for production ==="
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "=== Setting up storage ==="
php artisan storage:link

echo "=== Build complete! ==="
