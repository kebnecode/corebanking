@echo off
echo ========================================
echo AfriBank Core Banking System - Composer Setup
echo ========================================
echo.

REM Check if PHP is available
where php >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP not found in PATH
    echo Please ensure XAMPP PHP is in your system PATH
    echo Or run this script from XAMPP shell
    pause
    exit /b 1
)

echo PHP found: 
php -v
echo.

REM Check if Composer is installed
where composer >nul 2>&1
if %errorlevel% neq 0 (
    echo Composer not found. Installing Composer...
    echo.
    
    REM Download Composer installer
    php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    
    REM Verify installer
    php -r "if (hash_file('sha384', 'composer-setup.php') === 'dac665fdc30fdd8ec78b38b9800061b4150413ff2e3b6f88543c636f7cd84f6db9189d43a81e5503cda447da73c7e5b6') { echo 'Installer verified'; } else { echo 'Installer corrupt'; unlink('composer-setup.php'); exit(1); } echo PHP_EOL;"
    
    REM Install Composer globally
    php composer-setup.php --install-dir=C:\xampp\php --filename=composer
    php -r "unlink('composer-setup.php');"
    
    echo Composer installed successfully!
    echo.
) else (
    echo Composer already installed:
    composer --version
    echo.
)

REM Install dependencies
echo Installing project dependencies...
echo.
composer install --no-interaction --prefer-dist

if %errorlevel% equ 0 (
    echo.
    echo ========================================
    echo Setup completed successfully!
    echo ========================================
    echo.
    echo Next steps:
    echo 1. Configure your .env file
    echo 2. Run database migrations
    echo 3. Start the services using docker-compose up -d
    echo 4. Access the frontend at http://localhost:3000
    echo.
) else (
    echo.
    echo ========================================
    echo Setup failed!
    echo ========================================
    echo Please check the error messages above
    echo.
)

pause