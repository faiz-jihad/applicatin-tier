<?php
namespace App\Core;

class App {
    public function __construct() {
        $this->handleRequest();
    }

    private function handleRequest() {
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Remove query string
        $path = strtok($path, '?');
        
        // Routing sederhana
        try {
            $controller = new \App\Controllers\SensorController();
            
            switch (true) {
                case $path === '/sensor' && $method === 'GET':
                    $controller->getAllSensorData();
                    break;
                    
                case $path === '/sensor/stats' && $method === 'GET':
                    $controller->getSensorStats();
                    break;
                    
                case $path === '/sensor/create' && $method === 'POST':
                    $controller->createSensorData();
                    break;
                    
                case $path === '/sensor/clear' && $method === 'DELETE':
                    $controller->clearAllSensorData();
                    break;
                    
                case preg_match('/\/sensor\/(\d+)/', $path, $matches) && $method === 'GET':
                    $controller->getSensorById($matches[1]);
                    break;
                    
                case preg_match('/\/sensor\/update\/(\d+)/', $path, $matches) && $method === 'PUT':
                    $controller->updateSensorData($matches[1]);
                    break;
                    
                case preg_match('/\/sensor\/delete\/(\d+)/', $path, $matches) && $method === 'DELETE':
                    $controller->deleteSensorData($matches[1]);
                    break;
                    
                case $path === '/':
                    $this->sendResponse(200, [
                        'status' => 'success',
                        'message' => 'Smart Farming API is running!',
                        'endpoints' => [
                            'GET /sensor' => 'Get all sensor data',
                            'GET /sensor/stats' => 'Get sensor statistics',
                            'POST /sensor/create' => 'Create new sensor data',
                            'PUT /sensor/update/{id}' => 'Update sensor data',
                            'DELETE /sensor/delete/{id}' => 'Delete sensor data',
                            'DELETE /sensor/clear' => 'Clear all data'
                        ]
                    ]);
                    break;
                    
                default:
                    $this->sendResponse(404, [
                        'status' => 'error', 
                        'message' => 'Endpoint tidak ditemukan',
                        'path' => $path,
                        'method' => $method
                    ]);
                    break;
            }
            
        } catch (\Exception $e) {
            $this->sendResponse(500, [
                'status' => 'error',
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }

    private function sendResponse($code, $data) {
        http_response_code($code);
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');
        echo json_encode($data);
    }
}