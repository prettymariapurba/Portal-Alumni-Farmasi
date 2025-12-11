<?php
/**
 * API Router
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Get request URI and method
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Parse URI
$uri = parse_url($requestUri, PHP_URL_PATH);
$uri = str_replace('/api', '', $uri);
$uriParts = explode('/', trim($uri, '/'));

// Route endpoints
$endpoint = $uriParts[0] ?? 'index';
$id = $uriParts[1] ?? null;

// Include controllers
require_once __DIR__ . '/../app/Controllers/AlumniController.php';
require_once __DIR__ . '/../app/Controllers/TestimonialController.php';
require_once __DIR__ . '/../app/Controllers/StatisticsController.php';

try {
    switch ($endpoint) {
        case 'alumni':
            $controller = new AlumniController();
            break;
        case 'testimonials':
            $controller = new TestimonialController();
            break;
        case 'statistics':
            $controller = new StatisticsController();
            break;
        case 'health':
            echo json_encode([
                'status' => 'OK',
                'message' => 'Portal Alumni API is running',
                'timestamp' => date('Y-m-d H:i:s')
            ]);
            exit;
        default:
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Endpoint not found'
            ]);
            exit;
    }
    
    // Call appropriate method based on HTTP method
    switch ($requestMethod) {
        case 'GET':
            if ($id) {
                $controller->show($id);
            } else {
                $controller->index();
            }
            break;
        case 'POST':
            $controller->store();
            break;
        case 'PUT':
            $controller->update($id);
            break;
        case 'DELETE':
            $controller->destroy($id);
            break;
        default:
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
            break;
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error',
        'error' => $e->getMessage()
    ]);
}
