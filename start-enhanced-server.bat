@echo off
echo ========================================
echo AfriBank Core Banking System - Enhanced PHP Server
echo ========================================
echo.

REM Check if PHP is available
where php >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP not found in PATH
    echo Please ensure PHP is installed and in your system PATH
    pause
    exit /b 1
)

echo PHP found: 
php -v
echo.

REM Check if required directories exist
if not exist "storage" mkdir storage
if not exist "storage\logs" mkdir storage\logs
if not exist "storage\cache" mkdir storage\cache

echo Required directories created.
echo.

REM Start enhanced PHP built-in server
echo Starting Enhanced PHP built-in server on localhost:8000...
echo Access the application at: http://localhost:8000
echo Features available:
echo - Frontend at: http://localhost:8000
echo - API at: http://localhost:8000/api
echo - Auth API: http://localhost:8000/api/auth/login
echo - Customer API: http://localhost:8000/api/customer
echo - Account API: http://localhost:8000/api/account
echo - Transaction API: http://localhost:8000/api/transaction
echo - Payment API: http://localhost:8000/api/payment
echo - Loan API: http://localhost:8000/api/loan
echo - Card API: http://localhost:8000/api/card
echo - Investment API: http://localhost:8000/api/investment
echo - Forex API: http://localhost:8000/api/forex
echo - Admin: http://localhost:8000/admin
echo.
echo Press Ctrl+C to stop the server
echo.

php -S localhost:8000 enhanced-server.php

echo.
echo Server stopped.
echo Logs are available in storage/logs/
pause