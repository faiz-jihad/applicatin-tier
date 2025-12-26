<?php
// ===============================
// SMART FARMING API - FINAL INDEX
// ===============================

// Development error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===============================
// AUTOLOAD (PSR-4 SEDERHANA)
// ===============================
spl_autoload_register(function ($className) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $className, $len) !== 0) {
        return;
    }

    $relativeClass = substr($className, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// ===============================
// HEADERS + CORS
// ===============================
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ===============================
// REQUEST INFO
// ===============================
$requestUri    = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Remove query string
$requestUri = strtok($requestUri, '?');

// ===============================
// BASE PATH FIX (PENTING)
// ===============================
$basePath = '/application-tier-php-main/public';

if (strpos($requestUri, $basePath) === 0) {
    $requestUri = substr($requestUri, strlen($basePath));
}

if ($requestUri === '') {
    $requestUri = '/';
}

// ===============================
// ROUTER
// ===============================
try {
    $controller = new App\Controllers\SensorController();

    switch (true) {

        // ROOT
        case $requestUri === '/' && $requestMethod === 'GET':
            echo json_encode([
                'status' => 'success',
                'message' => 'Smart Farming API is running!',
                'endpoints' => [
                    'GET /sensor',
                    'GET /sensor/stats',
                    'POST /sensor/create',
                    'GET /sensor/{id}',
                    'PUT /sensor/update/{id}',
                    'DELETE /sensor/delete/{id}',
                    'DELETE /sensor/clear'
                ]
            ]);
            break;

        // GET ALL
        case $requestUri === '/sensor' && $requestMethod === 'GET':
            $controller->getAllSensorData();
            break;

        // STATS
        case $requestUri === '/sensor/stats' && $requestMethod === 'GET':
            $controller->getSensorStats();
            break;

        // CREATE
        case $requestUri === '/sensor/create' && $requestMethod === 'POST':
            $controller->createSensorData();
            break;

        // GET BY ID
        case preg_match('#^/sensor/(\d+)$#', $requestUri, $m) && $requestMethod === 'GET':
            $controller->getSensorById($m[1]);
            break;

        // UPDATE
        case preg_match('#^/sensor/update/(\d+)$#', $requestUri, $m) && $requestMethod === 'PUT':
            $controller->updateSensorData($m[1]);
            break;

        // DELETE
        case preg_match('#^/sensor/delete/(\d+)$#', $requestUri, $m) && $requestMethod === 'DELETE':
            $controller->deleteSensorData($m[1]);
            break;

        // CLEAR ALL
        case $requestUri === '/sensor/clear' && $requestMethod === 'DELETE':
            $controller->clearAllSensorData();
            break;

        // NOT FOUND
        default:
            http_response_code(404);
            echo json_encode([
                'status'  => 'error',
                'message' => 'Endpoint not found',
                'request' => $requestUri,
                'method'  => $requestMethod
            ]);
    }

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => $e->getMessage()
    ]);
} 
