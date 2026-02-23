<?php
/**
 * AfriBank Core Banking System - PHP Built-in Server Entry Point
 * 
 * This file serves as the entry point for the PHP built-in server.
 * It handles routing for the frontend and backend services.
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

// Load environment variables if available
if (file_exists(PROJECT_ROOT . '/.env')) {
    $lines = file(PROJECT_ROOT . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue; // Skip comments
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            // Remove quotes if present
            if (($value[0] == '"' && $value[strlen($value)-1] == '"') || 
                ($value[0] == "'" && $value[strlen($value)-1] == "'")) {
                $value = substr($value, 1, -1);
            }
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

// Set default timezone
date_default_timezone_set($_ENV['TIMEZONE'] ?? 'Africa/Lagos');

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
elseif (preg_match('/\.(css|js|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$/', $path)) {
    handleStaticAsset($path);
} 
// Handle other routes
else {
    handleOtherRoutes($path);
}

/**
 * Handle API requests
 */
function handleApiRequest($path, $fullUri) {
    // Extract service and endpoint
    $pathParts = explode('/', trim($path, '/'));
    if (isset($pathParts[1])) {
        $service = $pathParts[1];
        $endpoint = implode('/', array_slice($pathParts, 2));
        
        // Check if service exists
        $serviceDir = SERVICES_DIR . '/' . $service . '-service';
        if (is_dir($serviceDir)) {
            // For now, just serve a basic API response
            header('Content-Type: application/json');
            echo json_encode([
                'service' => $service,
                'endpoint' => $endpoint,
                'method' => $_SERVER['REQUEST_METHOD'],
                'message' => 'AfriBank Core Banking System API Endpoint',
                'timestamp' => date('c'),
                'status' => 'development'
            ]);
        } else {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Service not found', 'service' => $service]);
        }
    } else {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid API request']);
    }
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
    $filePath = PROJECT_ROOT . $path;
    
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
            'eot' => 'application/vnd.ms-fontobject'
        ];
        
        $contentType = $mimeTypes[$extension] ?? 'application/octet-stream';
        
        // Set cache headers for static assets
        header('Content-Type: ' . $contentType);
        header('Cache-Control: public, max-age=31536000'); // Cache for 1 year
        header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
        
        readfile($filePath);
    } else {
        http_response_code(404);
        echo "File not found";
    }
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