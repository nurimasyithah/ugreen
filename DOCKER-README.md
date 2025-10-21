# Project UGreen - Docker Development Setup

Setup development environment untuk Project UGreen menggunakan Docker.

## Prerequisites

- Docker
- Docker Compose

## Quick Start

1. **Clone repository dan masuk ke direktori:**
   ```bash
   cd /path/to/project-ugreen
   ```

2. **Jalankan setup script:**
   ```bash
   ./setup.sh
   ```

3. **Akses aplikasi:**
   - Website: http://localhost:8000
   - Database: localhost:3307

## Manual Setup

Jika ingin setup manual:

```bash
# Build dan start containers
docker-compose up -d --build

# Install dependencies
docker-compose exec app composer install

# Generate app key
docker-compose exec app php artisan key:generate

# Run migrations
docker-compose exec app php artisan migrate

# Cache config
docker-compose exec app php artisan config:cache
```

## Services

- **app**: PHP 8.0-fpm (Laravel aplikasi)
- **webserver**: Nginx (Web server)
- **db**: MySQL 8.0 (Database)

## Ports

- **8000**: Web application
- **3307**: MySQL database

## Useful Commands

```bash
# View logs
docker-compose logs app
docker-compose logs webserver
docker-compose logs db

# Access containers
docker-compose exec app bash
docker-compose exec webserver sh
docker-compose exec db mysql -u laravel -p

# Stop containers
docker-compose down

# Rebuild containers
docker-compose up -d --build

# Run artisan commands
docker-compose exec app php artisan migrate
docker-compose exec app php artisan tinker
```

## Database Connection

- **Host**: db (dari dalam container) atau localhost:3307 (dari host)
- **Database**: project_ugreen
- **Username**: laravel
- **Password**: secret

## Troubleshooting

### Permission Issues
```bash
docker-compose exec app chown -R laravel:www-data /var/www/storage
docker-compose exec app chown -R laravel:www-data /var/www/bootstrap/cache
```

### Clear Cache
```bash
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan view:clear
```

### Reset Database
```bash
docker-compose exec app php artisan migrate:fresh --seed
```
