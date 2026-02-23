<?php
// Simple redirect for root access
// If accessing the root directly, redirect to landing page
// Otherwise, let the enhanced server handle it

// Check if we're accessing the root with no specific route
$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);

// If accessing root directly, redirect to landing page
if ($path === '/' || $path === '/index.php') {
    // Simple redirect to landing page
    header('Location: frontend/landing.html');
    exit;
} else {
    // For all other requests, include the enhanced server
    require_once 'enhanced-server.php';
}
?>