<?php

/**
 * Core Banking System - Application Configuration
 * 
 * This file contains the main application configuration settings
 * for the Core Banking System.
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application. This value is used when the
    | framework needs to place the application's name in a notification or
    | any other location as required by the application or its packages.
    |
    */
    'name' => env('APP_NAME', 'AfriBank'),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | This value determines the "environment" your application is currently
    | running in. This may determine how you prefer to configure various
    | services the application utilizes.
    |
    */
    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When your application is in debug mode, detailed error messages with
    | stack traces will be shown on every error that occurs within your
    | application. If disabled, a simple generic error page is shown.
    |
    */
    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | This URL is used by the console to properly generate URLs when using
    | the Artisan command line tool. You should set this to the root of
    | your application so that it is used when running Artisan tasks.
    |
    */
    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default timezone for your application, which
    | will be used by the PHP date and date-time functions.
    |
    */
    'timezone' => 'Africa/Lagos',

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | The application locale determines the default locale that will be used
    | by the translation service provider.
    |
    */
    'locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Application Fallback Locale
    |--------------------------------------------------------------------------
    |
    | The fallback locale determines the locale to use when the current one
    | is not available.
    |
    */
    'fallback_locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | This key is used by the Illuminate encrypter service and should be set
    | to a random, 32 character string, otherwise these encrypted strings
    | will not be safe. Please do this before deploying an application!
    |
    */
    'key' => env('APP_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Autoloaded Service Providers
    |--------------------------------------------------------------------------
    |
    | The service providers listed here will be automatically loaded on the
    | request to your application. Feel free to add your own services to
    | this array to grant expanded functionality to your applications.
    |
    */
    'providers' => [
        // Core Banking Service Providers
        CoreBank\Auth\AuthServiceProvider::class,
        CoreBank\Account\AccountServiceProvider::class,
        CoreBank\Transaction\TransactionServiceProvider::class,
        CoreBank\Payment\PaymentServiceProvider::class,
        CoreBank\Loan\LoanServiceProvider::class,
        CoreBank\Card\CardServiceProvider::class,
        CoreBank\Customer\CustomerServiceProvider::class,
        CoreBank\Notification\NotificationServiceProvider::class,
        CoreBank\Reporting\ReportingServiceProvider::class,
        CoreBank\Investment\InvestmentServiceProvider::class,
        CoreBank\Forex\ForexServiceProvider::class,
        CoreBank\Audit\AuditServiceProvider::class,
        CoreBank\Fraud\FraudServiceProvider::class,
        CoreBank\AI\AIServiceProvider::class,
        CoreBank\Admin\AdminServiceProvider::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Class Aliases
    |--------------------------------------------------------------------------
    |
    | This array of class aliases will be registered when this application
    | is started. However, feel free to register as many as you wish as
    | the aliases are "lazy" loaded so they don't hinder performance.
    |
    */
    'aliases' => [
        'App' => Illuminate\Support\Facades\App::class,
        'Arr' => Illuminate\Support\Arr::class,
        'Artisan' => Illuminate\Support\Facades\Artisan::class,
        'Auth' => Illuminate\Support\Facades\Auth::class,
        'Blade' => Illuminate\Support\Facades\Blade::class,
        'Broadcast' => Illuminate\Support\Facades\Broadcast::class,
        'Bus' => Illuminate\Support\Facades\Bus::class,
        'Cache' => Illuminate\Support\Facades\Cache::class,
        'Config' => Illuminate\Support\Facades\Config::class,
        'Cookie' => Illuminate\Support\Facades\Cookie::class,
        'Crypt' => Illuminate\Support\Facades\Crypt::class,
        'Date' => Illuminate\Support\Facades\Date::class,
        'DB' => Illuminate\Support\Facades\DB::class,
        'Eloquent' => Illuminate\Database\Eloquent\Model::class,
        'Event' => Illuminate\Support\Facades\Event::class,
        'File' => Illuminate\Support\Facades\File::class,
        'Gate' => Illuminate\Support\Facades\Gate::class,
        'Hash' => Illuminate\Support\Facades\Hash::class,
        'Http' => Illuminate\Support\Facades\Http::class,
        'Js' => Illuminate\Support\Js::class,
        'Lang' => Illuminate\Support\Facades\Lang::class,
        'Log' => Illuminate\Support\Facades\Log::class,
        'Mail' => Illuminate\Support\Facades\Mail::class,
        'Notification' => Illuminate\Support\Facades\Notification::class,
        'Password' => Illuminate\Support\Facades\Password::class,
        'Queue' => Illuminate\Support\Facades\Queue::class,
        'RateLimiter' => Illuminate\Support\Facades\RateLimiter::class,
        'Redirect' => Illuminate\Support\Facades\Redirect::class,
        'Request' => Illuminate\Support\Facades\Request::class,
        'Response' => Illuminate\Support\Facades\Response::class,
        'Route' => Illuminate\Support\Facades\Route::class,
        'Schema' => Illuminate\Support\Facades\Schema::class,
        'Session' => Illuminate\Support\Facades\Session::class,
        'Storage' => Illuminate\Support\Facades\Storage::class,
        'Str' => Illuminate\Support\Str::class,
        'URL' => Illuminate\Support\Facades\URL::class,
        'Validator' => Illuminate\Support\Facades\Validator::class,
        'View' => Illuminate\Support\Facades\View::class,
        
        // Core Banking Aliases
        'JWTAuth' => CoreBank\Auth\Facades\JWTAuth::class,
        'PaymentGateway' => CoreBank\Payment\Facades\PaymentGateway::class,
        'NotificationService' => CoreBank\Notification\Facades\NotificationService::class,
        'AuditLogger' => CoreBank\Audit\Facades\AuditLogger::class,
        'FraudDetector' => CoreBank\Fraud\Facades\FraudDetector::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Core Banking System Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration specific to the Core Banking System
    |
    */
    'banking' => [
        // Default currency
        'default_currency' => env('DEFAULT_CURRENCY', 'NGN'),
        
        // Supported currencies
        'supported_currencies' => [
            'NGN', 'USD', 'EUR', 'GBP', 'GHS', 'KES', 'ZAR'
        ],
        
        // Transaction limits
        'transaction_limits' => [
            'daily_transfer_limit' => 5000000, // 5 million NGN
            'daily_withdrawal_limit' => 1000000, // 1 million NGN
            'max_single_transfer' => 1000000, // 1 million NGN
        ],
        
        // Account settings
        'account' => [
            'minimum_balance' => 1000, // 1,000 NGN
            'dormancy_period' => 365, // 1 year in days
        ],
        
        // Security settings
        'security' => [
            'max_login_attempts' => 3,
            'lockout_duration' => 900, // 15 minutes
            'password_min_length' => 8,
            'session_timeout' => 3600, // 1 hour
        ],
        
        // Interest rates
        'interest_rates' => [
            'savings_account' => 5.0, // 5% per annum
            'fixed_deposit' => [
                '3_months' => 8.0,
                '6_months' => 9.0,
                '12_months' => 10.0,
                '24_months' => 12.0,
            ],
        ],
        
        // Loan settings
        'loan' => [
            'processing_fee' => 2.0, // 2% of loan amount
            'max_loan_amount' => 5000000, // 5 million NGN
            'min_loan_amount' => 50000, // 50,000 NGN
            'max_tenure_months' => 60, // 5 years
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for API services and integrations
    |
    */
    'api' => [
        // API version
        'version' => 'v1',
        
        // Rate limiting
        'rate_limiting' => [
            'requests_per_minute' => 60,
            'requests_per_hour' => 1000,
        ],
        
        // CORS settings
        'cors' => [
            'allowed_origins' => explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost:3000')),
            'allowed_methods' => explode(',', env('CORS_ALLOWED_METHODS', 'GET,POST,PUT,DELETE,OPTIONS')),
            'allowed_headers' => explode(',', env('CORS_ALLOWED_HEADERS', 'Content-Type,Authorization,X-Requested-With')),
            'max_age' => 86400,
        ],
        
        // API documentation
        'documentation' => [
            'title' => 'AfriBank API Documentation',
            'version' => '1.0.0',
            'description' => 'API documentation for AfriBank Core Banking System',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Gateway Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for various payment gateways
    |
    */
    'payment' => [
        'interswitch' => [
            'merchant_id' => env('INTERSWITCH_MERCHANT_ID'),
            'service_id' => env('INTERSWITCH_SERVICE_ID'),
            'api_key' => env('INTERSWITCH_API_KEY'),
            'api_token' => env('INTERSWITCH_API_TOKEN'),
            'base_url' => env('INTERSWITCH_BASE_URL', 'https://webpay.interswitchng.com'),
            'sandbox' => (bool) env('INTERSWITCH_SANDBOX', true),
        ],
        
        'stripe' => [
            'public_key' => env('STRIPE_PUBLIC_KEY'),
            'secret_key' => env('STRIPE_SECRET_KEY'),
            'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        ],
        
        'flutterwave' => [
            'public_key' => env('FLUTTERWAVE_PUBLIC_KEY'),
            'secret_key' => env('FLUTTERWAVE_SECRET_KEY'),
            'encryption_key' => env('FLUTTERWAVE_ENCRYPTION_KEY'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Notification Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for notification services
    |
    */
    'notification' => [
        'email' => [
            'enabled' => (bool) env('EMAIL_NOTIFICATIONS_ENABLED', true),
            'from_address' => env('MAIL_FROM_ADDRESS', 'noreply@afribank.com'),
            'from_name' => env('MAIL_FROM_NAME', 'AfriBank'),
        ],
        
        'sms' => [
            'enabled' => (bool) env('SMS_NOTIFICATIONS_ENABLED', true),
            'provider' => env('SMS_PROVIDER', 'twilio'),
            'sender_id' => env('SMS_SENDER_ID', 'AfriBank'),
        ],
        
        'push' => [
            'enabled' => (bool) env('PUSH_NOTIFICATIONS_ENABLED', true),
            'fcm_server_key' => env('FCM_SERVER_KEY'),
        ],
        
        'webhook' => [
            'enabled' => (bool) env('WEBHOOK_NOTIFICATIONS_ENABLED', false),
            'url' => env('WEBHOOK_NOTIFICATION_URL'),
        ],
    ],
];