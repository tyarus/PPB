<?php
// api/get_users.php - Endpoint untuk mendapatkan daftar users
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $query = "SELECT id, username, created_at FROM users ORDER BY id DESC";
        $result = $conn->query($query);
        
        if (!$result) {
            sendResponse(false, 'Error query: ' . $conn->error);
        }
        
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = [
                'id' => intval($row['id']),
                'username' => $row['username'],
                'created_at' => $row['created_at']
            ];
        }
        
        sendResponse(true, 'Data users berhasil diambil', $users);
        
    } catch (Exception $e) {
        handleError($e);
    }
} else {
    sendResponse(false, 'Metode request harus GET');
}

$conn->close();
?>
