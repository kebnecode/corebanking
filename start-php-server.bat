@echo off
echo ========================================
echo AfriBank Core Banking System - PHP Server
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

REM Start PHP built-in server
echo Starting PHP built-in server on localhost:8000...
echo Access the application at: http://localhost:8000
echo Press Ctrl+C to stop the server
echo.

php -S localhost:8000 server.php

echo.
echo Server stopped.
pause