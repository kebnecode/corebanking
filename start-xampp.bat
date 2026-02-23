@echo off
echo ========================================
echo AfriBank Core Banking System - XAMPP Only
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

REM Set up project directories
echo Setting up project directories...
if not exist "storage" mkdir storage
if not exist "storage\logs" mkdir storage\logs
if not exist "storage\cache" mkdir storage\cache
if not exist "storage\sessions" mkdir storage\sessions
if not exist "bootstrap" mkdir bootstrap
if not exist "bootstrap\cache" mkdir bootstrap\cache

echo Directories created successfully!

echo.

REM Copy environment file if it doesn't exist
if not exist ".env" (
    echo Creating environment file...
    copy .env.example .env
    echo Environment file created!
) else (
    echo Environment file already exists
)

echo.

REM Display access information
echo ========================================
echo System Access Information
echo ========================================
echo.
echo Frontend: http://localhost/corebanking/frontend
echo Backend API: http://localhost/corebanking/api (when implemented)
echo phpMyAdmin: http://localhost/phpmyadmin
echo.
echo Project Structure:
echo C:\xampp\htdocs\corebanking\
echo ├── frontend\          (HTML/CSS/JS)
echo ├── services\          (PHP microservices)
echo ├── shared\            (Shared components)
echo ├── config\            (Configuration)
echo ├── storage\           (Storage files)
echo └── vendor\            (Composer packages)
echo.
echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo The Core Banking System frontend is ready.
echo Place your frontend files in the frontend directory.
echo Access the frontend at: http://localhost/corebanking/frontend
echo.
echo For backend services:
echo 1. Configure database in phpMyAdmin
echo 2. Set up your .env file
echo 3. Run Composer install in service directories
echo.

pause