<?php
require_once 'api_client.php';

// Mulai session untuk message handling
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $api = new ApiClient();
    
    try {
        $id = (int)$_POST['id'];
        if ($id <= 0) {
            throw new Exception('Invalid hairstyle ID');
        }

        $result = $api->deleteHairstyle($id);
        
        if ($result) {
            $_SESSION['message'] = 'Hairstyle deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete hairstyle (server returned unexpected response)';
        }
    } catch (Exception $e) {
        $_SESSION['error'] = 'Error: ' . $e->getMessage();
    }
    
    // Redirect kembali ke halaman hairstyles
    header('Location: hairstyles.php');
    exit();
}

// Jika akses langsung tanpa POST, redirect
header('Location: hairstyles.php');
exit();
?>