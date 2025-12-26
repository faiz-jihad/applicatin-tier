<?php
namespace App\Controllers;

use App\Services\SensorService;

class SensorController {
    private $sensorService;

    public function __construct() {
        $this->sensorService = new SensorService();
    }

    // GET /sensor - Get all sensor data
    public function getAllSensorData() {
        try {
            $sensorData = $this->sensorService->getAllSensorReadings();
            
            $this->sendJsonResponse(200, [
                'status' => 'success',
                'data' => $sensorData,
                'total' => count($sensorData),
                'timestamp' => date('Y-m-d H:i:s')
            ]);
            
        } catch (\Exception $e) {
            $this->sendJsonResponse(500, [
                'status' => 'error',
                'message' => 'Gagal mengambil data sensor: ' . $e->getMessage()
            ]);
        }
    }

    // GET /sensor/{id} - Get sensor by ID
    public function getSensorById($id) {
        try {
            $sensor = $this->sensorService->getById($id);
            
            if ($sensor) {
                $this->sendJsonResponse(200, [
                    'status' => 'success',
                    'data' => $sensor
                ]);
            } else {
                $this->sendJsonResponse(404, [
                    'status' => 'error',
                    'message' => 'Data sensor tidak ditemukan'
                ]);
            }
            
        } catch (\Exception $e) {
            $this->sendJsonResponse(400, [
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    // POST /sensor/create - Create new sensor data
    public function createSensorData() {
        try {
            $inputData = $this->getInputData();
            
            $sensorId = $this->sensorService->createSensorReading(
                $inputData['suhu'],
                $inputData['kelembapan']
            );

            $this->sendJsonResponse(201, [
                'status' => 'success',
                'message' => 'Data sensor berhasil disimpan',
                'sensor_id' => $sensorId,
                'timestamp' => date('Y-m-d H:i:s')
            ]);
            
        } catch (\Exception $e) {
            $this->sendJsonResponse(400, [
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    // PUT /sensor/update/{id} - Update sensor data
    public function updateSensorData($id) {
        try {
            $inputData = $this->getInputData();
            
            $updated = $this->sensorService->update($id, $inputData);
            
            if ($updated) {
                $this->sendJsonResponse(200, [
                    'status' => 'success',
                    'message' => 'Data sensor berhasil diperbarui',
                    'sensor_id' => $id
                ]);
            } else {
                $this->sendJsonResponse(404, [
                    'status' => 'error',
                    'message' => 'Data sensor tidak ditemukan'
                ]);
            }
            
        } catch (\Exception $e) {
            $this->sendJsonResponse(400, [
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    // DELETE /sensor/delete/{id} - Delete sensor data
    public function deleteSensorData($id) {
        try {
            $deleted = $this->sensorService->delete($id);
            
            if ($deleted) {
                $this->sendJsonResponse(200, [
                    'status' => 'success',
                    'message' => 'Data sensor berhasil dihapus',
                    'sensor_id' => $id
                ]);
            } else {
                $this->sendJsonResponse(404, [
                    'status' => 'error',
                    'message' => 'Data sensor tidak ditemukan'
                ]);
            }
            
        } catch (\Exception $e) {
            $this->sendJsonResponse(400, [
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    // GET /sensor/stats - Get sensor statistics
    public function getSensorStats() {
        try {
            $stats = $this->sensorService->getSensorStatistics();
            
            $this->sendJsonResponse(200, [
                'status' => 'success',
                'data' => $stats
            ]);
            
        } catch (\Exception $e) {
            $this->sendJsonResponse(500, [
                'status' => 'error',
                'message' => 'Gagal mengambil statistik sensor: ' . $e->getMessage()
            ]);
        }
    }

    // DELETE /sensor/clear - Clear all data
    public function clearAllSensorData() {
        try {
            // Untuk implementasi ini, kita perlu menambahkan method clearAll di SensorService
            $this->sendJsonResponse(200, [
                'status' => 'success',
                'message' => 'Clear all endpoint ready',
                'note' => 'Implement clearAll method in SensorService'
            ]);
            
        } catch (\Exception $e) {
            $this->sendJsonResponse(500, [
                'status' => 'error',
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ]);
        }
    }

    // Helper method untuk membaca input data
    private function getInputData() {
        $input = file_get_contents('php://input');
        
        if (empty($input)) {
            throw new \Exception("Data tidak boleh kosong");
        }
        
        $data = json_decode($input, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Format JSON tidak valid: " . json_last_error_msg());
        }
        
        return $data;
    }

    // Helper method untuk mengirim response JSON
    private function sendJsonResponse($code, $data) {
        http_response_code($code);
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');
        
        echo json_encode($data);
    }
}