<?php
/**
 * Portal Alumni Farmasi - Main Entry Point
 */

// Router untuk handling requests
$requestUri = $_SERVER['REQUEST_URI'];
$requestPath = parse_url($requestUri, PHP_URL_PATH);

// Handle API requests
if (strpos($requestPath, '/api/') === 0) {
    require_once __DIR__ . '/../routes/api.php';
    exit;
}

// Handle static files and pages
if ($requestPath === '/' || $requestPath === '/index.php') {
    require_once __DIR__ . '/index.html';
    exit;
}

// Check if file exists in public directory
$filePath = __DIR__ . $requestPath;
if (file_exists($filePath) && is_file($filePath)) {
    return false; // Let PHP built-in server handle it
}

// 404 Not Found
http_response_code(404);
echo '<!DOCTYPE html>
<html>
<head>
    <title>404 - Page Not Found</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        h1 { color: #333; }
        p { color: #666; }
        a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <h1>404 - Page Not Found</h1>
    <p>The page you are looking for does not exist.</p>
    <a href="/">Go to Homepage</a>
</body>
</html>';
