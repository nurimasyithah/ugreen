#!/bin/bash

echo " Starting Project UGreen Development Environment..."

# Build and start containers
echo " Building Docker containers..."
docker-compose up -d --build

# Wait for database to be ready
echo " Waiting for database to be ready..."
sleep 10

# Install composer dependencies
echo " Installing Composer dependencies..."
docker-compose exec app composer install

# Generate application key if not exists
echo " Generating application key..."
docker-compose exec app php artisan key:generate

# Run migrations
echo " Running database migrations..."
docker-compose exec app php artisan migrate

# Clear and cache config
echo " Caching configuration..."
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache

# Set proper permissions
echo " Setting proper permissions..."
docker-compose exec app chown -R laravel:www-data /var/www/storage
docker-compose exec app chown -R laravel:www-data /var/www/bootstrap/cache

echo " Setup complete!"
echo " Application is running at: http://localhost:8000"
echo " Database is available at: localhost:3307"
echo ""
echo "Useful commands:"
echo "  docker-compose logs app     # View application logs"
echo "  docker-compose logs webserver # View nginx logs"
echo "  docker-compose exec app bash # Access app container"
echo "  docker-compose down         # Stop all containers"
