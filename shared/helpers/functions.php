<?php

/**
 * Core Banking System - Shared Helper Functions
 * 
 * This file contains common utility functions used across the Core Banking System.
 * These functions provide essential functionality for security, validation, 
 * data processing, and system operations.
 */

if (!function_exists('env')) {
    /**
     * Get environment variable value
     * 
     * @param string $key Environment variable key
     * @param mixed $default Default value if key not found
     * @return mixed Environment variable value
     */
    function env($key, $default = null)
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        
        if ($value === false) {
            return $default;
        }
        
        // Handle boolean values
        switch (strtolower($value)) {
            case 'true':
            case '(true)':
                return true;
            case 'false':
            case '(false)':
                return false;
            case 'empty':
            case '(empty)':
                return '';
            case 'null':
            case '(null)':
                return null;
        }
        
        return $value;
    }
}

if (!function_exists('config')) {
    /**
     * Get configuration value
     * 
     * @param string $key Configuration key (dot notation)
     * @param mixed $default Default value
     * @return mixed Configuration value
     */
    function config($key, $default = null)
    {
        static $config = [];
        
        if (empty($config)) {
            $configFile = __DIR__ . '/../../config/app.php';
            if (file_exists($configFile)) {
                $config = require $configFile;
            }
        }
        
        $keys = explode('.', $key);
        $value = $config;
        
        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $default;
            }
            $value = $value[$k];
        }
        
        return $value;
    }
}

if (!function_exists('logger')) {
    /**
     * Log message to system log
     * 
     * @param string $message Log message
     * @param string $level Log level (debug, info, notice, warning, error, critical, alert, emergency)
     * @param array $context Additional context data
     * @return void
     */
    function logger($message, $level = 'info', $context = [])
    {
        if (class_exists('Monolog\Logger')) {
            // Use Monolog if available
            static $logger = null;
            
            if ($logger === null) {
                $logger = new \Monolog\Logger('corebank');
                $handler = new \Monolog\Handler\StreamHandler(
                    __DIR__ . '/../../storage/logs/app.log',
                    \Monolog\Logger::DEBUG
                );
                $logger->pushHandler($handler);
            }
            
            $logger->$level($message, $context);
        } else {
            // Fallback to error_log
            $timestamp = date('Y-m-d H:i:s');
            $contextStr = !empty($context) ? ' ' . json_encode($context) : '';
            error_log("[{$timestamp}] {$level}: {$message}{$contextStr}");
        }
    }
}

if (!function_exists('generate_uuid')) {
    /**
     * Generate UUID v4
     * 
     * @return string UUID string
     */
    function generate_uuid()
    {
        if (class_exists('Ramsey\Uuid\Uuid')) {
            return \Ramsey\Uuid\Uuid::uuid4()->toString();
        }
        
        // Fallback implementation
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
}

if (!function_exists('hash_password')) {
    /**
     * Hash password securely
     * 
     * @param string $password Plain text password
     * @return string Hashed password
     */
    function hash_password($password)
    {
        return password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536, // 64 MB
            'time_cost' => 4,       // 4 iterations
            'threads' => 3,         // 3 threads
        ]);
    }
}

if (!function_exists('verify_password')) {
    /**
     * Verify password against hash
     * 
     * @param string $password Plain text password
     * @param string $hash Hashed password
     * @return bool Password verification result
     */
    function verify_password($password, $hash)
    {
        return password_verify($password, $hash);
    }
}

if (!function_exists('generate_token')) {
    /**
     * Generate secure random token
     * 
     * @param int $length Token length
     * @return string Random token
     */
    function generate_token($length = 32)
    {
        return bin2hex(random_bytes($length));
    }
}

if (!function_exists('validate_bvn')) {
    /**
     * Validate Nigerian BVN (Bank Verification Number)
     * 
     * @param string $bvn BVN number
     * @return bool Validation result
     */
    function validate_bvn($bvn)
    {
        // BVN should be exactly 11 digits
        if (!preg_match('/^\d{11}$/', $bvn)) {
            return false;
        }
        
        // Additional validation can be added here
        // For now, we'll just check the format
        return true;
    }
}

if (!function_exists('validate_account_number')) {
    /**
     * Validate Nigerian bank account number
     * 
     * @param string $account Account number
     * @return bool Validation result
     */
    function validate_account_number($account)
    {
        // Account number should be exactly 10 digits
        return preg_match('/^\d{10}$/', $account);
    }
}

if (!function_exists('validate_phone')) {
    /**
     * Validate Nigerian phone number
     * 
     * @param string $phone Phone number
     * @return bool Validation result
     */
    function validate_phone($phone)
    {
        // Remove all non-digit characters
        $clean = preg_replace('/\D/', '', $phone);
        
        // Check if it's a valid Nigerian number
        if (preg_match('/^(\+?234|0)[789]\d{9}$/', $clean)) {
            return true;
        }
        
        return false;
    }
}

if (!function_exists('format_currency')) {
    /**
     * Format amount as currency
     * 
     * @param float $amount Amount to format
     * @param string $currency Currency code
     * @return string Formatted currency
     */
    function format_currency($amount, $currency = 'NGN')
    {
        $formatter = new NumberFormatter('en_NG', NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}

if (!function_exists('mask_string')) {
    /**
     * Mask sensitive string (e.g., account numbers, BVN)
     * 
     * @param string $string String to mask
     * @param int $visible_chars Number of visible characters at the end
     * @return string Masked string
     */
    function mask_string($string, $visible_chars = 4)
    {
        if (strlen($string) <= $visible_chars) {
            return $string;
        }
        
        $visible = substr($string, -$visible_chars);
        $masked = str_repeat('*', strlen($string) - $visible_chars);
        
        return $masked . $visible;
    }
}

if (!function_exists('calculate_interest')) {
    /**
     * Calculate simple interest
     * 
     * @param float $principal Principal amount
     * @param float $rate Annual interest rate (percentage)
     * @param int $time Time period in months
     * @return float Interest amount
     */
    function calculate_interest($principal, $rate, $time)
    {
        // Convert annual rate to monthly and time to years
        $monthly_rate = ($rate / 100) / 12;
        $years = $time / 12;
        
        return $principal * $monthly_rate * $time;
    }
}

if (!function_exists('send_email')) {
    /**
     * Send email using PHPMailer
     * 
     * @param string $to Recipient email
     * @param string $subject Email subject
     * @param string $body Email body
     * @param array $options Additional options
     * @return bool Send result
     */
    function send_email($to, $subject, $body, $options = [])
    {
        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            
            // Server settings
            $mail->isSMTP();
            $mail->Host = env('MAIL_HOST', 'localhost');
            $mail->SMTPAuth = true;
            $mail->Username = env('MAIL_USERNAME');
            $mail->Password = env('MAIL_PASSWORD');
            $mail->SMTPSecure = env('MAIL_ENCRYPTION', 'tls');
            $mail->Port = env('MAIL_PORT', 587);
            
            // Recipients
            $mail->setFrom(env('MAIL_FROM_ADDRESS', 'noreply@afribank.com'), env('MAIL_FROM_NAME', 'AfriBank'));
            $mail->addAddress($to);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            
            // Additional options
            if (isset($options['cc'])) {
                $mail->addCC($options['cc']);
            }
            
            if (isset($options['bcc'])) {
                $mail->addBCC($options['bcc']);
            }
            
            if (isset($options['reply_to'])) {
                $mail->addReplyTo($options['reply_to']);
            }
            
            return $mail->send();
            
        } catch (Exception $e) {
            logger("Email sending failed: " . $e->getMessage(), 'error');
            return false;
        }
    }
}

if (!function_exists('cache_remember')) {
    /**
     * Get item from cache or execute callback and cache result
     * 
     * @param string $key Cache key
     * @param int $ttl Time to live in seconds
     * @param callable $callback Callback to execute if cache miss
     * @return mixed Cached value
     */
    function cache_remember($key, $ttl, $callback)
    {
        try {
            $cache = \Symfony\Component\Cache\Adapter\RedisAdapter::createConnection(
                'redis://' . env('REDIS_HOST', '127.0.0.1') . ':' . env('REDIS_PORT', 6379)
            );
            
            $item = $cache->getItem($key);
            
            if (!$item->isHit()) {
                $value = $callback();
                $item->set($value);
                $item->expiresAfter($ttl);
                $cache->save($item);
                return $value;
            }
            
            return $item->get();
            
        } catch (Exception $e) {
            // Fallback to executing callback directly
            logger("Cache error: " . $e->getMessage(), 'warning');
            return $callback();
        }
    }
}

if (!function_exists('validate_transaction_pin')) {
    /**
     * Validate transaction PIN
     * 
     * @param string $pin Transaction PIN
     * @return bool Validation result
     */
    function validate_transaction_pin($pin)
    {
        // PIN should be exactly 4 digits
        return preg_match('/^\d{4}$/', $pin);
    }
}

if (!function_exists('encrypt_data')) {
    /**
     * Encrypt sensitive data
     * 
     * @param string $data Data to encrypt
     * @return string Encrypted data
     */
    function encrypt_data($data)
    {
        $key = env('APP_KEY');
        $cipher = 'AES-256-CBC';
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($cipher));
        
        $encrypted = openssl_encrypt($data, $cipher, $key, 0, $iv);
        
        return base64_encode($iv . $encrypted);
    }
}

if (!function_exists('decrypt_data')) {
    /**
     * Decrypt sensitive data
     * 
     * @param string $data Encrypted data
     * @return string Decrypted data
     */
    function decrypt_data($data)
    {
        $key = env('APP_KEY');
        $cipher = 'AES-256-CBC';
        $data = base64_decode($data);
        $iv_length = openssl_cipher_iv_length($cipher);
        $iv = substr($data, 0, $iv_length);
        $encrypted = substr($data, $iv_length);
        
        return openssl_decrypt($encrypted, $cipher, $key, 0, $iv);
    }
}