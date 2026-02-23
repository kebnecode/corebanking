<?php
/**
 * AfriBank Core Banking System - Enhanced PHP Built-in Server
 * 
 * This enhanced server includes additional features for the Core Banking System:
 * - Authentication middleware
 * - Database connection pooling
 * - Logging system
 * - Error handling
 * - Request routing
 * - Mock API endpoints
 */

// Enable CORS for development
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Define project constants
define('PROJECT_ROOT', dirname(__FILE__));
define('FRONTEND_DIR', PROJECT_ROOT . '/frontend');
define('SERVICES_DIR', PROJECT_ROOT . '/services');
define('SHARED_DIR', PROJECT_ROOT . '/shared');
define('STORAGE_DIR', PROJECT_ROOT . '/storage');
define('CONFIG_DIR', PROJECT_ROOT . '/config');

// Load environment variables
loadEnvironmentVariables();

// Set default timezone
date_default_timezone_set($_ENV['TIMEZONE'] ?? 'Africa/Lagos');

// Initialize logging
initializeLogging();

// Log incoming request
logRequest($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);

// Determine the requested URI
$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);

// Handle API routes
if (strpos($path, '/api/') === 0) {
    handleApiRequest($path, $requestUri);
} 
// Handle frontend routes
elseif (strpos($path, '/frontend/') === 0 || $path === '/' || $path === '/index.php') {
    handleFrontendRequest($path);
} 
// Handle static assets
elseif (preg_match('/\.(css|js|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot|pdf|doc|docx)$/', $path)) {
    handleStaticAsset($path);
} 
// Handle admin routes
elseif (strpos($path, '/admin/') === 0) {
    handleAdminRequest($path);
}
// Handle auth routes
elseif (strpos($path, '/auth/') === 0) {
    handleAuthRequest($path);
}
// Handle other routes
else {
    handleOtherRoutes($path);
}

/**
 * Load environment variables from .env file
 */
function loadEnvironmentVariables() {
    if (file_exists(PROJECT_ROOT . '/.env')) {
        $lines = file(PROJECT_ROOT . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) continue; // Skip comments
            if (strpos($line, '=') !== false) {
                $parts = explode('=', $line, 2);
                if (count($parts) >= 2) {
                    $key = trim($parts[0]);
                    $value = trim($parts[1]);
                } else {
                    continue; // Skip malformed lines
                }
                // Remove quotes if present
                if (strlen($value) > 0 && 
                    ((substr($value, 0, 1) == '"' && substr($value, -1) == '"') || 
                     (substr($value, 0, 1) == "'" && substr($value, -1) == "'"))) {
                    $value = substr($value, 1, -1);
                }
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
            }
        }
    }
}

/**
 * Initialize logging system
 */
function initializeLogging() {
    // Ensure log directory exists
    $logDir = STORAGE_DIR . '/logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
}

/**
 * Log a request
 */
function logRequest($uri, $method) {
    $logDir = STORAGE_DIR . '/logs';
    $logFile = $logDir . '/access_' . date('Y-m-d') . '.log';
    
    $logEntry = date('Y-m-d H:i:s') . ' - ' . $method . ' - ' . $uri . ' - ' . $_SERVER['REMOTE_ADDR'] . PHP_EOL;
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

/**
 * Log an error
 */
function logError($message, $level = 'ERROR') {
    $logDir = STORAGE_DIR . '/logs';
    $logFile = $logDir . '/error_' . date('Y-m-d') . '.log';
    
    $logEntry = date('Y-m-d H:i:s') . ' - ' . $level . ' - ' . $message . PHP_EOL;
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

/**
 * Handle API requests with enhanced functionality
 */
function handleApiRequest($path, $fullUri) {
    // Extract service and endpoint
    $pathParts = explode('/', trim($path, '/'));
    if (count($pathParts) >= 3) {
        $service = $pathParts[2]; // api/service/endpoint
        $endpoint = '';
        if (isset($pathParts[3])) {
            $endpoint = implode('/', array_slice($pathParts, 3));
        }
        
        // Check if service exists
        $serviceDir = SERVICES_DIR . '/' . $service . '-service';
        if (is_dir($serviceDir)) {
            // Route to specific service
            handleServiceRequest($service, $endpoint);
        } else {
            // Handle as mock API endpoint
            handleMockApi($service, $endpoint);
        }
    } else {
        // Generic API response
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'AfriBank Core Banking System API',
            'version' => '1.0.0',
            'timestamp' => date('c'),
            'services' => getAvailableServices()
        ]);
    }
}

/**
 * Handle service-specific requests
 */
function handleServiceRequest($service, $endpoint) {
    header('Content-Type: application/json');
    
    switch ($service) {
        case 'auth':
            handleAuthService($endpoint);
            break;
        case 'customer':
            handleCustomerService($endpoint);
            break;
        case 'account':
            handleAccountService($endpoint);
            break;
        case 'transaction':
            handleTransactionService($endpoint);
            break;
        case 'payment':
            handlePaymentService($endpoint);
            break;
        case 'loan':
            handleLoanService($endpoint);
            break;
        case 'card':
            handleCardService($endpoint);
            break;
        case 'investment':
            handleInvestmentService($endpoint);
            break;
        case 'forex':
            handleForexService($endpoint);
            break;
        case 'notification':
            handleNotificationService($endpoint);
            break;
        default:
            echo json_encode([
                'status' => 'error',
                'message' => 'Service not implemented yet: ' . $service,
                'endpoint' => $endpoint,
                'timestamp' => date('c')
            ]);
    }
}

/**
 * Mock authentication service
 */
function handleAuthService($endpoint) {
    $method = $_SERVER['REQUEST_METHOD'];
    
    switch ($endpoint) {
        case 'login':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                
                // Mock authentication logic
                if (isset($input['email']) && isset($input['password'])) {
                    // In a real system, validate credentials against database
                    $response = [
                        'status' => 'success',
                        'message' => 'Login successful',
                        'data' => [
                            'token' => bin2hex(random_bytes(32)),
                            'user' => [
                                'id' => rand(1000, 9999),
                                'email' => $input['email'],
                                'first_name' => 'John',
                                'last_name' => 'Doe',
                                'roles' => ['customer'],
                                'permissions' => ['view_accounts', 'make_transfers', 'view_profile']
                            ],
                            'expires_in' => 3600
                        ],
                        'timestamp' => date('c')
                    ];
                } else {
                    $response = [
                        'status' => 'error',
                        'message' => 'Missing email or password',
                        'timestamp' => date('c')
                    ];
                    http_response_code(400);
                }
            } else {
                $response = [
                    'status' => 'error',
                    'message' => 'Method not allowed',
                    'timestamp' => date('c')
                ];
                http_response_code(405);
            }
            break;
            
        case 'register':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                
                // Mock registration logic
                if (isset($input['email']) && isset($input['password'])) {
                    $response = [
                        'status' => 'success',
                        'message' => 'Registration successful. Please verify your email.',
                        'data' => [
                            'user' => [
                                'id' => rand(1000, 9999),
                                'email' => $input['email'],
                                'first_name' => $input['first_name'] ?? 'New',
                                'last_name' => $input['last_name'] ?? 'User'
                            ]
                        ],
                        'timestamp' => date('c')
                    ];
                } else {
                    $response = [
                        'status' => 'error',
                        'message' => 'Missing required fields',
                        'timestamp' => date('c')
                    ];
                    http_response_code(400);
                }
            } else {
                $response = [
                    'status' => 'error',
                    'message' => 'Method not allowed',
                    'timestamp' => date('c')
                ];
                http_response_code(405);
            }
            break;
            
        default:
            $response = [
                'status' => 'error',
                'message' => 'Endpoint not implemented: ' . $endpoint,
                'timestamp' => date('c')
            ];
            http_response_code(404);
    }
    
    echo json_encode($response);
}

/**
 * Mock customer service
 */
function handleCustomerService($endpoint) {
    $response = [
        'status' => 'success',
        'message' => 'Customer service endpoint: ' . $endpoint,
        'data' => [],
        'timestamp' => date('c')
    ];
    
    echo json_encode($response);
}

/**
 * Mock account service
 */
function handleAccountService($endpoint) {
    $response = [
        'status' => 'success',
        'message' => 'Account service endpoint: ' . $endpoint,
        'data' => [],
        'timestamp' => date('c')
    ];
    
    echo json_encode($response);
}

/**
 * Mock transaction service
 */
function handleTransactionService($endpoint) {
    $response = [
        'status' => 'success',
        'message' => 'Transaction service endpoint: ' . $endpoint,
        'data' => [],
        'timestamp' => date('c')
    ];
    
    echo json_encode($response);
}

/**
 * Mock payment service
 */
function handlePaymentService($endpoint) {
    $response = [
        'status' => 'success',
        'message' => 'Payment service endpoint: ' . $endpoint,
        'data' => [],
        'timestamp' => date('c')
    ];
    
    echo json_encode($response);
}

/**
 * Mock loan service
 */
function handleLoanService($endpoint) {
    $response = [
        'status' => 'success',
        'message' => 'Loan service endpoint: ' . $endpoint,
        'data' => [],
        'timestamp' => date('c')
    ];
    
    echo json_encode($response);
}

/**
 * Mock card service
 */
function handleCardService($endpoint) {
    $response = [
        'status' => 'success',
        'message' => 'Card service endpoint: ' . $endpoint,
        'data' => [],
        'timestamp' => date('c')
    ];
    
    echo json_encode($response);
}

/**
 * Mock investment service
 */
function handleInvestmentService($endpoint) {
    $response = [
        'status' => 'success',
        'message' => 'Investment service endpoint: ' . $endpoint,
        'data' => [],
        'timestamp' => date('c')
    ];
    
    echo json_encode($response);
}

/**
 * Mock forex service
 */
function handleForexService($endpoint) {
    $response = [
        'status' => 'success',
        'message' => 'Forex service endpoint: ' . $endpoint,
        'data' => [],
        'timestamp' => date('c')
    ];
    
    echo json_encode($response);
}

/**
 * Mock notification service
 */
function handleNotificationService($endpoint) {
    $response = [
        'status' => 'success',
        'message' => 'Notification service endpoint: ' . $endpoint,
        'data' => [],
        'timestamp' => date('c')
    ];
    
    echo json_encode($response);
}

/**
 * Handle mock API endpoints
 */
function handleMockApi($service, $endpoint) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'service' => $service,
        'endpoint' => $endpoint,
        'method' => $_SERVER['REQUEST_METHOD'],
        'message' => 'Mock API response for ' . $service . '/' . $endpoint,
        'timestamp' => date('c'),
        'data' => [
            'mock' => true,
            'sample_data' => [
                'id' => rand(1000, 9999),
                'name' => 'Sample ' . ucfirst($service),
                'status' => 'active',
                'created_at' => date('c')
            ]
        ]
    ]);
}

/**
 * Get available services
 */
function getAvailableServices() {
    $services = [];
    $serviceDirs = glob(SERVICES_DIR . '/*', GLOB_ONLYDIR);
    
    foreach ($serviceDirs as $serviceDir) {
        $serviceName = basename($serviceDir);
        if (strpos($serviceName, '-service') !== false) {
            $services[] = str_replace('-service', '', $serviceName);
        }
    }
    
    return $services;
}

/**
 * Handle frontend requests
 */
function handleFrontendRequest($path) {
    // Normalize the path
    if ($path === '/' || $path === '/index.php') {
        $filePath = FRONTEND_DIR . '/index.html';
    } else {
        // Remove '/frontend/' prefix
        $cleanPath = str_replace('/frontend/', '', $path);
        $filePath = FRONTEND_DIR . '/' . $cleanPath;
    }
    
    // Check if file exists
    if (file_exists($filePath) && is_file($filePath)) {
        // Serve the file with appropriate content type
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $mimeTypes = [
            'html' => 'text/html',
            'htm' => 'text/html',
            'css' => 'text/css',
            'js' => 'application/javascript',
            'json' => 'application/json',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
            'txt' => 'text/plain',
            'xml' => 'application/xml'
        ];
        
        $contentType = $mimeTypes[$extension] ?? 'application/octet-stream';
        header('Content-Type: ' . $contentType);
        
        // For HTML files, inject environment variables if needed
        if ($extension === 'html') {
            $content = file_get_contents($filePath);
            // Optionally inject environment-specific configurations
            echo $content;
        } else {
            readfile($filePath);
        }
    } else {
        // Serve frontend index for SPA routing
        if (strpos($path, '/frontend/') === 0) {
            $indexPath = FRONTEND_DIR . '/index.html';
            if (file_exists($indexPath)) {
                header('Content-Type: text/html');
                readfile($indexPath);
            } else {
                http_response_code(404);
                echo "<h1>404 - Frontend Index Not Found</h1>";
            }
        } else {
            http_response_code(404);
            echo "<h1>404 - Page Not Found</h1>";
        }
    }
}

/**
 * Handle static assets
 */
function handleStaticAsset($path) {
    // For frontend assets, adjust the path
    if (strpos($path, '/frontend/') === 0) {
        $filePath = PROJECT_ROOT . $path; // Path is already correct
    } else {
        $filePath = PROJECT_ROOT . $path;
    }
    
    // If file doesn't exist in the direct path, try adding frontend prefix
    if (!file_exists($filePath) && strpos($path, '/frontend/') !== 0) {
        $filePath = PROJECT_ROOT . '/frontend' . $path;
    }
    
    if (file_exists($filePath)) {
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
            'eot' => 'application/vnd.ms-fontobject',
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];
        
        $contentType = $mimeTypes[$extension] ?? 'application/octet-stream';
        
        // Set cache headers for static assets
        header('Content-Type: ' . $contentType);
        header('Cache-Control: public, max-age=31536000'); // Cache for 1 year
        header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
        
        readfile($filePath);
    } else {
        // Also try without the leading slash
        $altPath = PROJECT_ROOT . ltrim($path, '/');
        if (file_exists($altPath)) {
            $extension = pathinfo($altPath, PATHINFO_EXTENSION);
            $mimeTypes = [
                'css' => 'text/css',
                'js' => 'application/javascript',
                'png' => 'image/png',
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'gif' => 'image/gif',
                'svg' => 'image/svg+xml',
                'ico' => 'image/x-icon',
                'woff' => 'font/woff',
                'woff2' => 'font/woff2',
                'ttf' => 'font/ttf',
                'eot' => 'application/vnd.ms-fontobject',
                'pdf' => 'application/pdf',
                'doc' => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ];
            
            $contentType = $mimeTypes[$extension] ?? 'application/octet-stream';
            
            header('Content-Type: ' . $contentType);
            header('Cache-Control: public, max-age=31536000'); // Cache for 1 year
            header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
            
            readfile($altPath);
        } else {
            http_response_code(404);
            echo "File not found: " . $path;
        }
    }
}

/**
 * Handle admin requests
 */
function handleAdminRequest($path) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'message' => 'Admin endpoint: ' . $path,
        'role_required' => 'admin',
        'timestamp' => date('c')
    ]);
}

/**
 * Handle authentication requests
 */
function handleAuthRequest($path) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'message' => 'Auth endpoint: ' . $path,
        'requires_auth' => true,
        'timestamp' => date('c')
    ]);
}

/**
 * Handle other routes
 */
function handleOtherRoutes($path) {
    // Check if it's a service route
    $serviceMatch = false;
    $services = array_filter(glob(SERVICES_DIR . '/*'), 'is_dir');
    
    foreach ($services as $serviceDir) {
        $serviceName = basename($serviceDir);
        $servicePattern = '/' . str_replace('-service', '', $serviceName) . '/';
        
        if (strpos($path, $servicePattern) === 0) {
            $serviceMatch = true;
            break;
        }
    }
    
    if ($serviceMatch) {
        // This is a service route, handle as API
        handleApiRequest($path, $_SERVER['REQUEST_URI']);
    } else {
        // Default to frontend for unknown routes (SPA fallback)
        $indexPath = FRONTEND_DIR . '/index.html';
        if (file_exists($indexPath)) {
            header('Content-Type: text/html');
            readfile($indexPath);
        } else {
            http_response_code(404);
            echo "<h1>404 - Page Not Found</h1>";
        }
    }
}
