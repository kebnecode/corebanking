@echo off
echo ========================================
echo AfriBank Core Banking System - Startup
echo ========================================
echo.

REM Check if XAMPP is running
echo Checking if XAMPP services are running...
netstat -an | findstr :80 >nul
if %errorlevel% equ 0 (
    echo Apache is running on port 80
) else (
    echo Apache is not running. Please start XAMPP Control Panel and start Apache.
    pause
    exit /b 1
)

netstat -an | findstr :3306 >nul
if %errorlevel% equ 0 (
    echo MySQL is running on port 3306
) else (
    echo MySQL is not running. Please start XAMPP Control Panel and start MySQL.
    pause
    exit /b 1
)

echo.

REM Start Docker services
echo Starting Docker services...
docker-compose up -d

if %errorlevel% equ 0 (
    echo Docker services started successfully!
) else (
    echo Failed to start Docker services. Please check Docker installation.
    pause
    exit /b 1
)

echo.

REM Wait for services to be ready
echo Waiting for services to initialize...
timeout /t 10 /nobreak >nul

echo.

REM Display access information
echo ========================================
echo System Access Information
echo ========================================
echo.
echo Frontend: http://localhost:3000
echo API Gateway: http://localhost:8000/api
echo phpMyAdmin: http://localhost:8080
echo Redis Commander: http://localhost:8081
echo MailHog: http://localhost:8025
echo.
echo ========================================
echo Services Status
echo ========================================
echo.

REM Check service status
echo Checking service status:
docker-compose ps

echo.
echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo The Core Banking System is now running.
echo Use the URLs above to access different components.
echo.
echo To stop the system, run: docker-compose down
echo.

pause