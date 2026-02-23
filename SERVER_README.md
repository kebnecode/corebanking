# AfriBank Core Banking System - Enhanced PHP Server

## Overview
This document explains how to run the AfriBank Core Banking System using PHP's built-in server.

## Features
- **Frontend Hosting**: Serves the complete banking frontend
- **API Endpoints**: Mock API endpoints for all banking services
- **Authentication**: Mock authentication system
- **CORS Support**: Proper CORS configuration for development
- **Logging**: Request and error logging
- **Static Assets**: Efficient static asset serving
- **SPA Routing**: Single Page Application routing support

## Available Services
The enhanced server provides mock implementations for all core banking services:

### Authentication Service
- `/api/auth/login` - User login
- `/api/auth/register` - User registration
- `/api/auth/logout` - User logout

### Customer Service
- `/api/customer/profile` - Customer profile management
- `/api/customer/kyc` - KYC verification

### Account Service
- `/api/account/list` - List customer accounts
- `/api/account/create` - Create new account
- `/api/account/{id}` - Account details

### Transaction Service
- `/api/transaction/list` - Transaction history
- `/api/transaction/transfer` - Money transfers
- `/api/transaction/{id}` - Transaction details

### Payment Service
- `/api/payment/initiate` - Initiate payment
- `/api/payment/callback` - Payment callback
- `/api/payment/{reference}` - Payment status

### Loan Service
- `/api/loan/products` - Loan products
- `/api/loan/apply` - Apply for loan
- `/api/loan/my-loans` - Customer loans

### Card Service
- `/api/card/list` - Customer cards
- `/api/card/request` - Request new card
- `/api/card/block` - Block card

### Investment Service
- `/api/investment/products` - Investment products
- `/api/investment/portfolio` - Customer portfolio
- `/api/investment/create` - Create investment

### Forex Service
- `/api/forex/rates` - Exchange rates
- `/api/forex/convert` - Currency conversion
- `/api/forex/exchange` - Currency exchange

## Running the Server

### Method 1: Using Batch File (Windows)
```cmd
start-enhanced-server.bat
```

### Method 2: Using Command Line
```cmd
php -S localhost:8000 enhanced-server.php
```

### Method 3: Using PHP Built-in Server
```cmd
php -S localhost:8000 server.php
```

## Access Points
- **Frontend**: http://localhost:8000
- **API Root**: http://localhost:8000/api
- **Auth API**: http://localhost:8000/api/auth
- **Admin**: http://localhost:8000/admin

## Configuration
The server reads configuration from the `.env` file in the project root:
- Port configuration (hardcoded to 8000)
- CORS settings
- Timezone
- Logging configuration

## Logging
The server creates log files in the `storage/logs/` directory:
- `access_YYYY-MM-DD.log` - Access logs
- `error_YYYY-MM-DD.log` - Error logs

## Development
The enhanced server is designed for development purposes and includes:
- Mock data for all API endpoints
- CORS headers for frontend-backend communication
- Detailed request logging
- Error handling and reporting
- Static asset caching

## Production Note
This server is intended for development and testing. For production deployment, use a proper web server like Apache or Nginx with PHP-FPM.

## Troubleshooting
- Ensure PHP 8.1+ is installed
- Check that the required extensions are available
- Verify that port 8000 is not in use
- Make sure the `.env` file exists with proper configuration

## Next Steps
1. Run the server using `start-enhanced-server.bat`
2. Access the frontend at http://localhost:8000
3. Test API endpoints
4. Implement actual backend services
5. Connect to real databases