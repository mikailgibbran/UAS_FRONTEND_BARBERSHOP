<?php
require_once 'config.php';

class ApiClient {
    private $apiBaseUrl;

    public function __construct() {
        $this->apiBaseUrl = API_BASE_URL;
    }

    private function callApi($method, $endpoint, $data = null) {
        $url = $this->apiBaseUrl . $endpoint;
        $ch = curl_init($url);
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
        } elseif ($method === 'PUT' || $method === 'DELETE') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        }
        
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            throw new Exception('CURL error: ' . curl_error($ch));
        }
        
        curl_close($ch);
        
        return [
            'status' => $httpCode,
            'data' => json_decode($response, true) ?? []
        ];
    }

    // Hairstyle methods
    public function getHairstyles() {
        return $this->callApi('GET', '/hairstyles/');
    }

    public function getHairstyle($id) {
        return $this->callApi('GET', '/hairstyles/' . $id);
    }

    public function createHairstyle($data) {
        return $this->callApi('POST', '/hairstyles/', $data);
    }

    public function updateHairstyle($data) {
        return $this->callApi('PUT', '/hairstyles/' . $data['id'], $data);
    }

    // Dalam class ApiClient, perbaiki method deleteHairstyle
    public function deleteHairstyle($id) {
        $response = $this->callApi('DELETE', '/hairstyles/' . $id);
    
        // Pastikan status code adalah 200 atau 204 (standard untuk DELETE success)
        if ($response['status'] === 200 || $response['status'] === 204) {
            return true;
        }
        
        // Jika ada pesan error dari API, lempar exception
        if (!empty($response['data']['message'])) {
            throw new Exception($response['data']['message']);
        }
    
    return false;
}

    // Customer methods
    public function getCustomers() {
        return $this->callApi('GET', '/customers/');
    }

    public function createCustomer($data) {
        return $this->callApi('POST', '/customers/', $data);
    }

    public function deleteCustomer($id) {
        return $this->callApi('DELETE', '/customers/' . $id);
    }
}
?>