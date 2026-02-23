# AfriBank Core Banking System - XAMPP Setup Script
Write-Host "========================================" -ForegroundColor Green
Write-Host "AfriBank Core Banking System - XAMPP Only" -ForegroundColor Green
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

# Set up project directories
Write-Host "Setting up project directories..." -ForegroundColor Yellow

$directories = @(
    "storage",
    "storage\logs",
    "storage\cache",
    "storage\sessions",
    "bootstrap",
    "bootstrap\cache"
)

foreach ($dir in $directories) {
    if (!(Test-Path $dir)) {
        New-Item -ItemType Directory -Path $dir -Force | Out-Null
        Write-Host "  Created: $dir" -ForegroundColor White
    }
}

Write-Host "Directories created successfully!" -ForegroundColor Green

Write-Host ""

# Copy environment file if it doesn't exist
if (!(Test-Path ".env")) {
    Write-Host "Creating environment file..." -ForegroundColor Yellow
    Copy-Item ".env.example" ".env"
    Write-Host "Environment file created!" -ForegroundColor Green
} else {
    Write-Host "Environment file already exists" -ForegroundColor Yellow
}

Write-Host ""

# Display access information
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "System Access Information" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Frontend: http://localhost/corebanking/frontend" -ForegroundColor White
Write-Host "Backend API: http://localhost/corebanking/api (when implemented)" -ForegroundColor White
Write-Host "phpMyAdmin: http://localhost/phpmyadmin" -ForegroundColor White
Write-Host ""
Write-Host "Project Structure:" -ForegroundColor Yellow
Write-Host "C:\xampp\htdocs\corebanking\"
Write-Host "├── frontend\          (HTML/CSS/JS)"
Write-Host "├── services\          (PHP microservices)"
Write-Host "├── shared\            (Shared components)"
Write-Host "├── config\            (Configuration)"
Write-Host "├── storage\           (Storage files)"
Write-Host "└── vendor\            (Composer packages)"
Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host "Setup Complete!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "The Core Banking System frontend is ready." -ForegroundColor White
Write-Host "Place your frontend files in the frontend directory." -ForegroundColor White
Write-Host "Access the frontend at: http://localhost/corebanking/frontend" -ForegroundColor Cyan
Write-Host ""
Write-Host "For backend services:" -ForegroundColor Yellow
Write-Host "1. Configure database in phpMyAdmin" -ForegroundColor White
Write-Host "2. Set up your .env file" -ForegroundColor White
Write-Host "3. Run Composer install in service directories" -ForegroundColor White
Write-Host ""

Pause