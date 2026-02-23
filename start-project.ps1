# AfriBank Core Banking System - Startup Script
Write-Host "========================================" -ForegroundColor Green
Write-Host "AfriBank Core Banking System - Startup" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""

# Check if XAMPP is running
Write-Host "Checking if XAMPP services are running..." -ForegroundColor Yellow

$apacheRunning = netstat -an | Select-String ":80" | Measure-Object | Select-Object -ExpandProperty Count
if ($apacheRunning -gt 0) {
    Write-Host "Apache is running on port 80" -ForegroundColor Green
} else {
    Write-Host "Apache is not running. Please start XAMPP Control Panel and start Apache." -ForegroundColor Red
    Pause
    exit 1
}

$mysqlRunning = netstat -an | Select-String ":3306" | Measure-Object | Select-Object -ExpandProperty Count
if ($mysqlRunning -gt 0) {
    Write-Host "MySQL is running on port 3306" -ForegroundColor Green
} else {
    Write-Host "MySQL is not running. Please start XAMPP Control Panel and start MySQL." -ForegroundColor Red
    Pause
    exit 1
}

Write-Host ""

# Start Docker services
Write-Host "Starting Docker services..." -ForegroundColor Yellow
try {
    docker-compose up -d
    if ($LASTEXITCODE -eq 0) {
        Write-Host "Docker services started successfully!" -ForegroundColor Green
    } else {
        Write-Host "Failed to start Docker services. Please check Docker installation." -ForegroundColor Red
        Pause
        exit 1
    }
} catch {
    Write-Host "Error starting Docker services: $($_.Exception.Message)" -ForegroundColor Red
    Pause
    exit 1
}

Write-Host ""

# Wait for services to be ready
Write-Host "Waiting for services to initialize..." -ForegroundColor Yellow
Start-Sleep -Seconds 10

Write-Host ""

# Display access information
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "System Access Information" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Frontend: http://localhost:3000" -ForegroundColor White
Write-Host "API Gateway: http://localhost:8000/api" -ForegroundColor White
Write-Host "phpMyAdmin: http://localhost:8080" -ForegroundColor White
Write-Host "Redis Commander: http://localhost:8081" -ForegroundColor White
Write-Host "MailHog: http://localhost:8025" -ForegroundColor White
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Services Status" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check service status
Write-Host "Checking service status:" -ForegroundColor Yellow
docker-compose ps

Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host "Setup Complete!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "The Core Banking System is now running." -ForegroundColor White
Write-Host "Use the URLs above to access different components." -ForegroundColor White
Write-Host ""
Write-Host "To stop the system, run: docker-compose down" -ForegroundColor Yellow
Write-Host ""

Pause