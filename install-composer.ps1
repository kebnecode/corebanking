# AfriBank Core Banking System - Composer Setup Script
Write-Host "========================================" -ForegroundColor Green
Write-Host "AfriBank Core Banking System - Composer Setup" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""

# Check if PHP is available
try {
    $phpVersion = php -v
    Write-Host "PHP found:" -ForegroundColor Green
    Write-Host $phpVersion.Split("`n")[0] -ForegroundColor Yellow
    Write-Host ""
} catch {
    Write-Host "ERROR: PHP not found in PATH" -ForegroundColor Red
    Write-Host "Please ensure XAMPP PHP is in your system PATH" -ForegroundColor Red
    Write-Host "Or run this script from XAMPP shell" -ForegroundColor Red
    Pause
    exit 1
}

# Check if Composer is installed
try {
    $composerVersion = composer --version
    Write-Host "Composer already installed:" -ForegroundColor Green
    Write-Host $composerVersion -ForegroundColor Yellow
    Write-Host ""
} catch {
    Write-Host "Composer not found. Installing Composer..." -ForegroundColor Yellow
    Write-Host ""
    
    # Download Composer installer
    try {
        php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
        
        # Verify installer
        $expectedHash = 'dac665fdc30fdd8ec78b38b9800061b4150413ff2e3b6f88543c636f7cd84f6db9189d43a81e5503cda447da73c7e5b6'
        $actualHash = Get-FileHash composer-setup.php -Algorithm SHA384
        if ($actualHash.Hash -ne $expectedHash) {
            Write-Host "Installer corrupt" -ForegroundColor Red
            Remove-Item composer-setup.php -ErrorAction SilentlyContinue
            exit 1
        }
        Write-Host "Installer verified" -ForegroundColor Green
        
        # Install Composer globally
        php composer-setup.php --install-dir=C:\xampp\php --filename=composer
        Remove-Item composer-setup.php -ErrorAction SilentlyContinue
        
        Write-Host "Composer installed successfully!" -ForegroundColor Green
        Write-Host ""
    } catch {
        Write-Host "Failed to install Composer: $($_.Exception.Message)" -ForegroundColor Red
        Remove-Item composer-setup.php -ErrorAction SilentlyContinue
        Pause
        exit 1
    }
}

# Install dependencies
Write-Host "Installing project dependencies..." -ForegroundColor Yellow
Write-Host ""

try {
    composer install --no-interaction --prefer-dist
    if ($LASTEXITCODE -eq 0) {
        Write-Host ""
        Write-Host "========================================" -ForegroundColor Green
        Write-Host "Setup completed successfully!" -ForegroundColor Green
        Write-Host "========================================" -ForegroundColor Green
        Write-Host ""
        Write-Host "Next steps:" -ForegroundColor Yellow
        Write-Host "1. Configure your .env file" -ForegroundColor White
        Write-Host "2. Run database migrations" -ForegroundColor White
        Write-Host "3. Start the services using docker-compose up -d" -ForegroundColor White
        Write-Host "4. Access the frontend at http://localhost:3000" -ForegroundColor White
        Write-Host ""
    } else {
        Write-Host ""
        Write-Host "========================================" -ForegroundColor Red
        Write-Host "Setup failed!" -ForegroundColor Red
        Write-Host "========================================" -ForegroundColor Red
        Write-Host "Please check the error messages above" -ForegroundColor Red
        Write-Host ""
    }
} catch {
    Write-Host "Error during installation: $($_.Exception.Message)" -ForegroundColor Red
}

Pause