<?php
namespace App\Services;

class WebSocketService {
    private $webSocketUrl;
    
    public function __construct() {
        // URL WebSocket server (Node.js)
        $this->webSocketUrl = 'http://localhost:3000/broadcast';
    }
    
    /**
     * Kirim notifikasi ke WebSocket server
     */
    public function broadcast($data) {
        try {
            $jsonData = json_encode($data);
            
            $options = [
                'http' => [
                    'method'  => 'POST',
                    'header'  => 'Content-Type: application/json',
                    'content' => $jsonData,
                    'timeout' => 3 // Timeout 3 detik
                ]
            ];
            
            $context = stream_context_create($options);
            $result = @file_get_contents($this->webSocketUrl, false, $context);
            
            if ($result === FALSE) {
                // Fallback: log error
                error_log('WebSocket broadcast failed: ' . $this->getLastError());
                return false;
            }
            
            return true;
        } catch (\Exception $e) {
            error_log('WebSocket error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Notifikasi untuk CRUD operasi Mahasiswa
     */
    public function notifyMahasiswaUpdate($action, $mahasiswaId, $data = null) {
        $notification = [
            'type' => 'mahasiswa_update',
            'action' => strtoupper($action), // CREATE, UPDATE, DELETE
            'id' => $mahasiswaId,
            'timestamp' => date('Y-m-d H:i:s'),
            'data' => $data
        ];
        
        return $this->broadcast($notification);
    }
    
    private function getLastError() {
        $error = error_get_last();
        return $error ? $error['message'] : 'Unknown error';
    }
}
?>