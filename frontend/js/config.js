// Core Banking System - Configuration
const CONFIG = {
    // API Configuration
    API_BASE_URL: 'http://localhost:8000/api',
    API_TIMEOUT: 10000,
    
    // Authentication
    TOKEN_KEY: 'auth_token',
    USER_KEY: 'user_data',
    REFRESH_TOKEN_KEY: 'refresh_token',
    
    // Services
    SERVICES: {
        AUTH: '/auth',
        CUSTOMER: '/customer',
        ACCOUNT: '/account',
        TRANSACTION: '/transaction',
        PAYMENT: '/payment',
        LOAN: '/loan',
        CARD: '/card',
        NOTIFICATION: '/notification',
        REPORTING: '/reporting',
        ADMIN: '/admin',
        FRAUD: '/fraud',
        AUDIT: '/audit',
        INVESTMENT: '/investment',
        CURRENCY: '/currency',
        AI: '/ai'
    },
    
    // Pagination
    DEFAULT_PAGE_SIZE: 10,
    MAX_PAGE_SIZE: 100,
    
    // Cache
    CACHE_DURATION: 300000, // 5 minutes
    
    // Validation
    MIN_PASSWORD_LENGTH: 8,
    MAX_PASSWORD_LENGTH: 128,
    
    // Currency
    DEFAULT_CURRENCY: 'NGN',
    SUPPORTED_CURRENCIES: ['NGN', 'USD', 'EUR', 'GBP'],
    
    // Date Format
    DATE_FORMAT: 'YYYY-MM-DD',
    DATETIME_FORMAT: 'YYYY-MM-DD HH:mm:ss',
    
    // Toast
    TOAST_DURATION: 5000,
    TOAST_POSITION: 'top-right'
};

// Export for use in modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CONFIG;
}