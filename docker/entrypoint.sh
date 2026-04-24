#!/bin/bash

echo "🚀 Starting Laravel setup..."

# Wait for MySQL
echo "⏳ Waiting for MySQL..."
until php -r "try { new PDO('mysql:host=db;dbname=ig_scheduler', 'root', 'root123'); echo 'DB connected'; } catch(Exception \$e) { exit(1); }"; do
    echo "❌ DB not ready... retrying"
    sleep 2
done

echo "✅ Database is ready!"

# Create .env if not exists
if [ ! -f .env ]; then
    cp .env.example .env
    echo "✅ .env created"
fi

# Install dependencies
composer install --no-dev --optimize-autoloader

# Generate key
php artisan key:generate --force

# Clear cache
php artisan config:clear
php artisan cache:clear

# Run migrations
php artisan migrate --force

# Storage link
php artisan storage:link || true

# Fix permissions
chmod -R 775 storage bootstrap/cache

echo "✅ Laravel setup complete"

# Start services
service nginx start
php-fpm