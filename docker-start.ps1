# Docker Quick Start Script for Laravel SMS School
# This script automates the Docker setup process

Write-Host "==================================" -ForegroundColor Cyan
Write-Host "Laravel Docker Setup Script" -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""

# Check if Docker is running
Write-Host "Checking Docker status..." -ForegroundColor Yellow
try {
    docker info | Out-Null
    Write-Host "✓ Docker is running" -ForegroundColor Green
} catch {
    Write-Host "✗ Docker is not running. Please start Docker Desktop first." -ForegroundColor Red
    exit 1
}

# Stop and remove existing containers
Write-Host "`nStopping existing containers..." -ForegroundColor Yellow
docker-compose down

# Build images
Write-Host "`nBuilding Docker images..." -ForegroundColor Yellow
docker-compose build

if ($LASTEXITCODE -ne 0) {
    Write-Host "✗ Build failed. Please check the errors above." -ForegroundColor Red
    exit 1
}

Write-Host "✓ Images built successfully" -ForegroundColor Green

# Start containers
Write-Host "`nStarting containers..." -ForegroundColor Yellow
docker-compose up -d

if ($LASTEXITCODE -ne 0) {
    Write-Host "✗ Failed to start containers." -ForegroundColor Red
    exit 1
}

Write-Host "✓ Containers started successfully" -ForegroundColor Green

# Wait for MySQL to be ready
Write-Host "`nWaiting for MySQL to be ready..." -ForegroundColor Yellow
Start-Sleep -Seconds 10

# Run Laravel setup commands
Write-Host "`nRunning Laravel setup commands..." -ForegroundColor Yellow

Write-Host "  - Generating application key..." -ForegroundColor Gray
docker-compose exec -T app php artisan key:generate --force

Write-Host "  - Running migrations..." -ForegroundColor Gray
docker-compose exec -T app php artisan migrate --force

Write-Host "  - Seeding database..." -ForegroundColor Gray
docker-compose exec -T app php artisan db:seed --force

Write-Host "  - Creating storage link..." -ForegroundColor Gray
docker-compose exec -T app php artisan storage:link

Write-Host "  - Clearing caches..." -ForegroundColor Gray
docker-compose exec -T app php artisan config:clear
docker-compose exec -T app php artisan route:clear
docker-compose exec -T app php artisan view:clear

Write-Host "`n✓ Laravel setup completed successfully!" -ForegroundColor Green

# Show container status
Write-Host "`nContainer Status:" -ForegroundColor Cyan
docker-compose ps

# Show access information
Write-Host "`n==================================" -ForegroundColor Cyan
Write-Host "Setup Complete!" -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Application URL: http://localhost:8000" -ForegroundColor Green
Write-Host ""
Write-Host "Default Credentials:" -ForegroundColor Yellow
Write-Host "  Email: saas@admin.com" -ForegroundColor White
Write-Host "  Password: password123" -ForegroundColor White
Write-Host ""
Write-Host "Database Connection (from host):" -ForegroundColor Yellow
Write-Host "  Host: 127.0.0.1" -ForegroundColor White
Write-Host "  Port: 3307" -ForegroundColor White
Write-Host "  Database: sms_school" -ForegroundColor White
Write-Host "  Username: root" -ForegroundColor White
Write-Host "  Password: root" -ForegroundColor White
Write-Host ""
Write-Host "Useful Commands:" -ForegroundColor Yellow
Write-Host "  View logs: docker-compose logs -f" -ForegroundColor White
Write-Host "  Stop: docker-compose stop" -ForegroundColor White
Write-Host "  Restart: docker-compose restart" -ForegroundColor White
Write-Host "  Shell access: docker-compose exec app bash" -ForegroundColor White
Write-Host ""
