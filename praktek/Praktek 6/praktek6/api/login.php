<?php
// api/login.php - Endpoint untuk login
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get POST data
        $data = json_decode(file_get_contents("php://input"), true);
        
        // Validasi input
        if (empty($data['username']) || empty($data['password'])) {
            sendResponse(false, 'Username dan password harus diisi');
        }
        
        $username = trim($data['username']);
        $password = trim($data['password']);
        
        // Query user
        $query = "SELECT id, username, password FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);
        
        if (!$stmt) {
            sendResponse(false, 'Error prepare statement: ' . $conn->error);
        }
        
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'Username atau password salah');
        }
        
        $user = $result->fetch_assoc();
        $stmt->close();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            $userData = [
                'id' => intval($user['id']),
                'username' => $user['username']
            ];
            
            sendResponse(true, 'Login berhasil', $userData);
        } else {
            sendResponse(false, 'Username atau password salah');
        }
        
    } catch (Exception $e) {
        handleError($e);
    }
} else {
    sendResponse(false, 'Metode request harus POST');
}

$conn->close();
?>
