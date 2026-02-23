# Composer Setup for AfriBank Core Banking System

## Overview
This document explains how to set up and use Composer for the AfriBank Core Banking System.

## Prerequisites
- PHP 8.1 or higher
- Composer installed globally
- XAMPP (Apache and MySQL running)

## Installation

### 1. Run the Installation Script
You can use either the batch file or PowerShell script:

**Windows Batch:**
```cmd
install-composer.bat
```

**PowerShell:**
```powershell
.\install-composer.ps1
```

### 2. Manual Installation
If you prefer manual installation:

```bash
# Install dependencies
composer install

# Generate autoload files
composer dump-autoload
```

## Project Structure
```
corebanking/
├── composer.json          # Project dependencies
├── composer.lock          # Locked dependencies
├── vendor/               # Installed packages
├── shared/               # Shared code and helpers
│   ├── helpers/          # Helper functions
│   └── src/              # Shared classes
├── config/               # Configuration files
├── .env.example          # Environment example
└── .env                  # Environment configuration (generated)
```

## Available Commands

### Development Commands
```bash
# Run tests
composer test

# Check code quality
composer analyze

# Fix code style
composer cs-fix

# Check code style
composer cs-check
```

### Dependency Management
```bash
# Update dependencies
composer update

# Add new package
composer require vendor/package

# Remove package
composer remove vendor/package

# Dump autoload files
composer dump-autoload
```

## Environment Configuration

After installation, copy `.env.example` to `.env` and configure:

```bash
cp .env.example .env
```

Key configuration variables:
- `APP_KEY` - Application encryption key (auto-generated)
- `DB_*` - Database configuration
- `REDIS_*` - Redis configuration
- `MAIL_*` - Mail configuration
- Payment gateway settings (Interswitch, Stripe, Flutterwave)

## Shared Components

### Helper Functions
The system includes useful helper functions in `shared/helpers/functions.php`:

- `env()` - Get environment variables
- `config()` - Get configuration values
- `logger()` - Log messages
- `generate_uuid()` - Generate UUIDs
- `hash_password()` - Secure password hashing
- `validate_*()` - Various validation functions
- `format_currency()` - Currency formatting
- `send_email()` - Email sending
- `cache_remember()` - Cache with fallback

### Installer Class
The `CoreBank\Shared\Installer` class handles:
- Directory creation
- Environment setup
- Permission setting
- Cache clearing
- Migration checking

## Security Considerations

1. **Never commit `.env` file** to version control
2. **Keep `APP_KEY` secret** and never share it
3. **Use strong passwords** for all services
4. **Regularly update dependencies** for security patches
5. **Enable HTTPS** in production environment

## Troubleshooting

### Common Issues

1. **Composer not found**
   ```bash
   # Install Composer globally
   php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
   php composer-setup.php --install-dir=C:\xampp\php --filename=composer
   ```

2. **Permission denied**
   ```bash
   # Set proper permissions (Windows)
   icacls storage /grant Users:F /T
   icacls bootstrap/cache /grant Users:F /T
   ```

3. **Autoload errors**
   ```bash
   # Regenerate autoload files
   composer dump-autoload --optimize
   ```

4. **Dependency conflicts**
   ```bash
   # Update with force
   composer update --with-dependencies
   ```

## Next Steps

After successful Composer setup:

1. Configure your `.env` file
2. Run database migrations
3. Start the services using `start-project.bat` or `start-project.ps1`
4. Access the frontend at `http://localhost:3000`

## Additional Resources

- [Composer Documentation](https://getcomposer.org/doc/)
- [PHP Standards Recommendations](https://www.php-fig.org/psr/)
- [Laravel Documentation](https://laravel.com/docs) (for reference)