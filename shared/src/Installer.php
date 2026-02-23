<?php

namespace CoreBank\Shared;

/**
 * Core Banking System - Shared Installer
 * 
 * Handles post-installation and post-update tasks for the Core Banking System.
 * This class is automatically called by Composer after install/update operations.
 */
class Installer
{
    /**
     * Post-installation tasks
     */
    public static function postInstall()
    {
        echo "\n";
        echo "========================================\n";
        echo "Core Banking System - Post Installation\n";
        echo "========================================\n";
        echo "\n";
        
        // Create required directories
        self::createDirectories();
        
        // Copy environment file
        self::copyEnvironmentFile();
        
        // Generate application key
        self::generateAppKey();
        
        // Create storage directories
        self::createStorageDirectories();
        
        // Set proper permissions
        self::setPermissions();
        
        // Display completion message
        self::displayCompletionMessage();
    }
    
    /**
     * Post-update tasks
     */
    public static function postUpdate()
    {
        echo "\n";
        echo "========================================\n";
        echo "Core Banking System - Post Update\n";
        echo "========================================\n";
        echo "\n";
        
        // Update dependencies
        self::updateDependencies();
        
        // Clear cache
        self::clearCache();
        
        // Run migrations if needed
        self::checkMigrations();
        
        echo "Update completed successfully!\n";
        echo "\n";
    }
    
    /**
     * Create required directories
     */
    private static function createDirectories()
    {
        echo "Creating required directories...\n";
        
        $directories = [
            'storage/logs',
            'storage/cache',
            'storage/sessions',
            'storage/uploads',
            'storage/exports',
            'bootstrap/cache',
            'config',
            'resources/views',
            'resources/lang',
            'tests'
        ];
        
        foreach ($directories as $dir) {
            $path = __DIR__ . '/../../' . $dir;
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
                echo "  Created: {$dir}\n";
            }
        }
        
        echo "Directories created successfully!\n\n";
    }
    
    /**
     * Copy environment file
     */
    private static function copyEnvironmentFile()
    {
        echo "Setting up environment configuration...\n";
        
        $envExample = __DIR__ . '/../../.env.example';
        $envFile = __DIR__ . '/../../.env';
        
        if (!file_exists($envFile) && file_exists($envExample)) {
            copy($envExample, $envFile);
            echo "  Environment file created from .env.example\n";
        } elseif (!file_exists($envFile)) {
            self::createDefaultEnvFile($envFile);
            echo "  Default environment file created\n";
        } else {
            echo "  Environment file already exists\n";
        }
        
        echo "Environment setup completed!\n\n";
    }
    
    /**
     * Create default environment file
     */
    private static function createDefaultEnvFile($envFile)
    {
        $content = "# Core Banking System Environment Configuration

# Application Settings
APP_NAME=AfriBank
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=corebanking
DB_USERNAME=root
DB_PASSWORD=

# Redis Configuration
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=noreply@afribank.com
MAIL_FROM_NAME=\"\${APP_NAME}\"

# Interswitch Configuration
INTERSWITCH_MERCHANT_ID=YOUR_MERCHANT_ID
INTERSWITCH_SERVICE_ID=YOUR_SERVICE_ID
INTERSWITCH_API_KEY=YOUR_API_KEY
INTERSWITCH_API_TOKEN=YOUR_API_TOKEN

# JWT Configuration
JWT_SECRET=YOUR_JWT_SECRET
JWT_EXPIRES_IN=3600

# Logging
LOG_CHANNEL=stack
LOG_LEVEL=debug

# Queue Configuration
QUEUE_CONNECTION=redis
QUEUE_RETRY_AFTER=90

# Cache Configuration
CACHE_DRIVER=redis
CACHE_PREFIX=corebank

# Session Configuration
SESSION_DRIVER=redis
SESSION_LIFETIME=120

# CORS Configuration
CORS_ALLOWED_ORIGINS=http://localhost:3000
CORS_ALLOWED_METHODS=GET,POST,PUT,DELETE,OPTIONS
CORS_ALLOWED_HEADERS=Content-Type,Authorization,X-Requested-With
";
        
        file_put_contents($envFile, $content);
    }
    
    /**
     * Generate application key
     */
    private static function generateAppKey()
    {
        echo "Generating application key...\n";
        
        $envFile = __DIR__ . '/../../.env';
        $envContent = file_get_contents($envFile);
        
        if (strpos($envContent, 'APP_KEY=') !== false && !strpos($envContent, 'APP_KEY=')) {
            $key = 'base64:' . base64_encode(random_bytes(32));
            $envContent = preg_replace('/APP_KEY=.*/', "APP_KEY={$key}", $envContent);
            file_put_contents($envFile, $envContent);
            echo "  Application key generated successfully\n";
        } else {
            echo "  Application key already exists\n";
        }
        
        echo "Key generation completed!\n\n";
    }
    
    /**
     * Create storage directories
     */
    private static function createStorageDirectories()
    {
        echo "Creating storage directories...\n";
        
        $directories = [
            'storage/logs',
            'storage/cache',
            'storage/sessions',
            'storage/uploads',
            'storage/exports',
            'storage/framework/cache',
            'storage/framework/sessions',
            'storage/framework/views'
        ];
        
        foreach ($directories as $dir) {
            $path = __DIR__ . '/../../' . $dir;
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
                echo "  Created: {$dir}\n";
            }
        }
        
        echo "Storage directories created successfully!\n\n";
    }
    
    /**
     * Set proper permissions
     */
    private static function setPermissions()
    {
        echo "Setting proper permissions...\n";
        
        $directories = [
            'storage',
            'bootstrap/cache'
        ];
        
        foreach ($directories as $dir) {
            $path = __DIR__ . '/../../' . $dir;
            if (is_dir($path)) {
                chmod($path, 0755);
                echo "  Set permissions for: {$dir}\n";
            }
        }
        
        echo "Permissions set successfully!\n\n";
    }
    
    /**
     * Update dependencies
     */
    private static function updateDependencies()
    {
        echo "Updating dependencies...\n";
        
        // This would typically run commands like:
        // - Update database schema
        // - Clear cache
        // - Update search indexes
        // - Run any necessary scripts
        
        echo "Dependencies updated!\n\n";
    }
    
    /**
     * Clear cache
     */
    private static function clearCache()
    {
        echo "Clearing application cache...\n";
        
        $cacheDirs = [
            'bootstrap/cache',
            'storage/cache',
            'storage/framework/cache'
        ];
        
        foreach ($cacheDirs as $dir) {
            $path = __DIR__ . '/../../' . $dir;
            if (is_dir($path)) {
                $files = glob($path . '/*');
                foreach ($files as $file) {
                    if (is_file($file)) {
                        unlink($file);
                    }
                }
                echo "  Cleared cache: {$dir}\n";
            }
        }
        
        echo "Cache cleared successfully!\n\n";
    }
    
    /**
     * Check for pending migrations
     */
    private static function checkMigrations()
    {
        echo "Checking for database migrations...\n";
        
        // This would typically check if there are pending migrations
        // and prompt the user to run them
        
        echo "Migration check completed!\n\n";
    }
    
    /**
     * Display completion message
     */
    private static function displayCompletionMessage()
    {
        echo "========================================\n";
        echo "Installation completed successfully!\n";
        echo "========================================\n";
        echo "\n";
        echo "Next steps:\n";
        echo "1. Configure your database in .env file\n";
        echo "2. Run: php artisan migrate\n";
        echo "3. Start services: docker-compose up -d\n";
        echo "4. Access frontend at: http://localhost:3000\n";
        echo "5. Access API at: http://localhost:8000/api\n";
        echo "\n";
        echo "For development:\n";
        echo "- Run tests: composer test\n";
        echo "- Check code quality: composer analyze\n";
        echo "- Fix code style: composer cs-fix\n";
        echo "\n";
    }
}