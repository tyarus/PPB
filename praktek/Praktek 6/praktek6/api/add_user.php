<?php
// api/add_user.php - Endpoint untuk menambah user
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
        
        // Validasi panjang username
        if (strlen($username) < 3) {
            sendResponse(false, 'Username minimal 3 karakter');
        }
        
        // Validasi panjang password
        if (strlen($password) < 6) {
            sendResponse(false, 'Password minimal 6 karakter');
        }
        
        // Check if username already exists
        $checkQuery = "SELECT id FROM users WHERE username = ?";
        $stmt = $conn->prepare($checkQuery);
        
        if (!$stmt) {
            sendResponse(false, 'Error prepare statement: ' . $conn->error);
        }
        
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            sendResponse(false, 'Username sudah terdaftar');
        }
        
        $stmt->close();
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        // Insert user
        $insertQuery = "INSERT INTO users (username, password, created_at) VALUES (?, ?, NOW())";
        $stmt = $conn->prepare($insertQuery);
        
        if (!$stmt) {
            sendResponse(false, 'Error prepare statement: ' . $conn->error);
        }
        
        $stmt->bind_param("ss", $username, $hashedPassword);
        
        if ($stmt->execute()) {
            $userId = $conn->insert_id;
            
            $user = [
                'id' => $userId,
                'username' => $username,
                'created_at' => date('Y-m-d\TH:i:s.000\Z')
            ];
            
            sendResponse(true, 'User berhasil ditambahkan', $user);
        } else {
            sendResponse(false, 'Gagal menambahkan user: ' . $stmt->error);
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
