<?php
// api/delete_user.php - Endpoint untuk menghapus user
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get POST data
        $data = json_decode(file_get_contents("php://input"), true);
        
        // Validasi input
        if (empty($data['id'])) {
            sendResponse(false, 'ID user harus diisi');
        }
        
        $userId = intval($data['id']);
        
        if ($userId <= 0) {
            sendResponse(false, 'ID user tidak valid');
        }
        
        // Check if user exists
        $checkQuery = "SELECT id FROM users WHERE id = ?";
        $stmt = $conn->prepare($checkQuery);
        
        if (!$stmt) {
            sendResponse(false, 'Error prepare statement: ' . $conn->error);
        }
        
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'User tidak ditemukan');
        }
        
        $stmt->close();
        
        // Delete user
        $deleteQuery = "DELETE FROM users WHERE id = ?";
        $stmt = $conn->prepare($deleteQuery);
        
        if (!$stmt) {
            sendResponse(false, 'Error prepare statement: ' . $conn->error);
        }
        
        $stmt->bind_param("i", $userId);
        
        if ($stmt->execute()) {
            sendResponse(true, 'User berhasil dihapus', ['id' => $userId]);
        } else {
            sendResponse(false, 'Gagal menghapus user: ' . $stmt->error);
        }
        
        $stmt->close();
        
    } catch (Exception $e) {
        handleError($e);
    }
} else {
    sendResponse(false, 'Metode request harus POST');
}

$conn->close();
?>
