# Docker Setup for Laravel SMS School Management System

This guide will help you run the Laravel SMS School Management System using Docker and Docker Compose.

## Prerequisites

- Docker Desktop (Windows/Mac) or Docker Engine (Linux)
- Docker Compose (included with Docker Desktop)
- At least 4GB of RAM available for Docker

## Services Included

The Docker setup includes the following services:

- **app**: Laravel PHP 8.2-FPM application
- **nginx**: Nginx web server (port 8000)
- **mysql**: MySQL 8.0 database (port 3307)
- **redis**: Redis cache and queue backend (port 6380)

## Quick Start

### Option 1: Automated Setup (Recommended for Windows)

Run the PowerShell script that automates everything:

```powershell
.\docker-start.ps1
```

This script will:
- Check if Docker is running
- Build images
- Start containers
- Run migrations and seeders
- Display access information

### Option 2: Manual Setup

### 1. Copy Environment File

```powershell
# Copy the Docker environment file
Copy-Item .env.docker .env
```

Or manually copy `.env.docker` to `.env` and adjust any settings as needed.

### 2. Build and Start Containers

```powershell
# Build the Docker images
docker-compose build

# Start all services in detached mode
docker-compose up -d
```

### 3. Install Dependencies and Setup Application

```powershell
# Enter the app container
docker-compose exec app bash

# Inside the container, run:
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Exit the container
exit
```

### 4. Access the Application

Open your browser and visit: **http://localhost:8000**

Default credentials (created by seeder):
- Email: `saas@admin.com`
- Password: `password123`

## Useful Docker Commands

### View Running Containers
```powershell
docker-compose ps
```

### View Logs
```powershell
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f app
docker-compose logs -f nginx
docker-compose logs -f mysql
```

### Execute Commands in Containers
```powershell
# Run artisan commands
docker-compose exec app php artisan migrate
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear

# Access MySQL
docker-compose exec mysql mysql -u root -proot sms_school

# Access Redis CLI
docker-compose exec redis redis-cli
```

### Stop and Remove Containers
```powershell
# Stop containers
docker-compose stop

# Stop and remove containers
docker-compose down

# Stop and remove containers + volumes (WARNING: deletes database data)
docker-compose down -v
```

### Rebuild Containers
```powershell
# Rebuild after code changes
docker-compose build --no-cache

# Restart specific service
docker-compose restart app
docker-compose restart nginx
```

## Port Mappings

- **Application (Nginx)**: http://localhost:8000
- **MySQL**: localhost:3307 (connect from host)
- **Redis**: localhost:6380 (connect from host)

## Database Access from Host Machine

You can connect to MySQL from your host machine using:

- **Host**: `127.0.0.1`
- **Port**: `3307`
- **Database**: `sms_school`
- **Username**: `root`
- **Password**: `root`

## Environment Variables

Key environment variables for Docker (already set in `.env.docker`):

```env
DB_HOST=mysql          # Container name of MySQL service
DB_PORT=3306           # Internal port (not the mapped port)
DB_DATABASE=sms_school
DB_USERNAME=root
DB_PASSWORD=root

REDIS_HOST=redis       # Container name of Redis service
REDIS_PORT=6379        # Internal port

CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

## Running Queue Workers (Optional)

If your application uses queues, uncomment the `queue` service in `docker-compose.yml` and restart:

```powershell
docker-compose up -d queue
```

Or run manually:
```powershell
docker-compose exec app php artisan queue:work
```

## File Permissions Issues

If you encounter permission issues with storage or cache:

```powershell
docker-compose exec app chown -R www-data:www-data /var/www/html/storage
docker-compose exec app chown -R www-data:www-data /var/www/html/bootstrap/cache
docker-compose exec app chmod -R 775 /var/www/html/storage
docker-compose exec app chmod -R 775 /var/www/html/bootstrap/cache
```

## Development Workflow

### Making Code Changes

Since the application directory is mounted as a volume, any changes you make to the code on your host machine will be immediately reflected in the container. However:

- For `.env` changes: `docker-compose restart app`
- For composer.json changes: `docker-compose exec app composer install`
- For config changes: `docker-compose exec app php artisan config:clear`

### Building Frontend Assets

```powershell
# Install Node dependencies (if not already installed)
docker-compose exec app npm install

# Build for development
docker-compose exec app npm run dev

# Build for production
docker-compose exec app npm run build
```

## Troubleshooting

### Container won't start
```powershell
# Check logs
docker-compose logs app

# Rebuild from scratch
docker-compose down -v
docker-compose build --no-cache
docker-compose up -d
```

### Database connection issues
```powershell
# Verify MySQL is running
docker-compose ps mysql

# Check MySQL logs
docker-compose logs mysql

# Verify connection from app container
docker-compose exec app php artisan tinker
# Then run: DB::connection()->getPdo();
```

### Port conflicts
If ports 8000, 3307, or 6380 are already in use, edit `docker-compose.yml` to use different ports:
```yaml
ports:
  - "8001:80"  # Change 8000 to 8001
```

### Clear all caches
```powershell
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
docker-compose exec app php artisan view:clear
docker-compose exec app composer dump-autoload
```

## Production Deployment

For production:

1. Update `.env` with production settings:
   - Set `APP_ENV=production`
   - Set `APP_DEBUG=false`
   - Use strong `DB_PASSWORD`
   - Configure proper `APP_URL`

2. Use optimized Docker build:
   - Uncomment `--no-dev` in Dockerfile for composer
   - Use `npm run build` instead of `npm run dev`

3. Consider using Docker secrets for sensitive data

4. Set up proper backup strategies for MySQL volume

## Support

For issues specific to this Docker setup, check:
- Docker logs: `docker-compose logs`
- Laravel logs: `storage/logs/laravel.log`
- Nginx logs: Available through `docker-compose logs nginx`

---

**Note**: This Docker setup is configured for both development and can be adapted for production use with proper security configurations.
