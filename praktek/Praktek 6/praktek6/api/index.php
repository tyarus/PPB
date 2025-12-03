<?php
// api/index.php - Dokumentasi API dan testing endpoint

require_once 'config.php';

// Jika request adalah GET, tampilkan dokumentasi
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inventaris API Documentation</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                padding: 20px;
            }
            
            .container {
                max-width: 1000px;
                margin: 0 auto;
                background: white;
                border-radius: 10px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.3);
                overflow: hidden;
            }
            
            header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 30px;
                text-align: center;
            }
            
            header h1 {
                font-size: 2.5em;
                margin-bottom: 10px;
            }
            
            header p {
                font-size: 1.1em;
                opacity: 0.9;
            }
            
            .content {
                padding: 30px;
            }
            
            .endpoint {
                margin-bottom: 30px;
                padding: 20px;
                background: #f5f5f5;
                border-left: 4px solid #667eea;
                border-radius: 5px;
            }
            
            .endpoint h3 {
                color: #667eea;
                margin-bottom: 10px;
                font-size: 1.3em;
            }
            
            .method {
                display: inline-block;
                padding: 5px 10px;
                border-radius: 3px;
                color: white;
                font-weight: bold;
                margin-bottom: 10px;
                font-size: 0.9em;
            }
            
            .method.post {
                background: #f39c12;
            }
            
            .method.get {
                background: #27ae60;
            }
            
            .url {
                background: white;
                padding: 10px;
                border-radius: 5px;
                margin: 10px 0;
                font-family: 'Courier New', monospace;
                border: 1px solid #ddd;
                overflow-x: auto;
            }
            
            .params, .response {
                margin-top: 15px;
            }
            
            .params h4, .response h4 {
                color: #333;
                margin-bottom: 8px;
            }
            
            pre {
                background: #222;
                color: #0f0;
                padding: 15px;
                border-radius: 5px;
                overflow-x: auto;
                font-size: 0.9em;
            }
            
            .status {
                display: inline-block;
                padding: 20px;
                margin: 10px 5px;
                border-radius: 5px;
                text-align: center;
                color: white;
                font-weight: bold;
            }
            
            .status.success {
                background: #27ae60;
            }
            
            .status.error {
                background: #e74c3c;
            }
            
            .info-box {
                background: #e8f4f8;
                border-left: 4px solid #3498db;
                padding: 15px;
                margin: 20px 0;
                border-radius: 5px;
            }
            
            .info-box strong {
                color: #2980b9;
            }
            
            footer {
                background: #f5f5f5;
                padding: 20px;
                text-align: center;
                color: #666;
                border-top: 1px solid #ddd;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <header>
                <h1>📦 Inventaris App API</h1>
                <p>REST API Documentation</p>
            </header>
            
            <div class="content">
                <div class="info-box">
                    <strong>✓ API Status:</strong> Server berjalan dengan baik
                </div>
                
                <h2>📋 Daftar Endpoint</h2>
                
                <!-- Login Endpoint -->
                <div class="endpoint">
                    <h3>🔐 Login User</h3>
                    <span class="method post">POST</span>
                    <div class="url">/login.php</div>
                    
                    <div class="params">
                        <h4>Parameters:</h4>
                        <pre>{
  "username": "string",
  "password": "string"
}</pre>
                    </div>
                    
                    <div class="response">
                        <h4>Response Success:</h4>
                        <pre>{
  "success": true,
  "message": "Login berhasil",
  "data": {
    "id": 1,
    "username": "admin"
  }
}</pre>
                    </div>
                </div>
                
                <!-- Add User Endpoint -->
                <div class="endpoint">
                    <h3>➕ Tambah User</h3>
                    <span class="method post">POST</span>
                    <div class="url">/add_user.php</div>
                    
                    <div class="params">
                        <h4>Parameters:</h4>
                        <pre>{
  "username": "string (min 3 karakter)",
  "password": "string (min 6 karakter)"
}</pre>
                    </div>
                    
                    <div class="response">
                        <h4>Response Success:</h4>
                        <pre>{
  "success": true,
  "message": "User berhasil ditambahkan",
  "data": {
    "id": 2,
    "username": "user_baru",
    "created_at": "2024-12-03T10:30:00.000Z"
  }
}</pre>
                    </div>
                </div>
                
                <!-- Delete User Endpoint -->
                <div class="endpoint">
                    <h3>🗑️ Hapus User</h3>
                    <span class="method post">POST</span>
                    <div class="url">/delete_user.php</div>
                    
                    <div class="params">
                        <h4>Parameters:</h4>
                        <pre>{
  "id": "integer"
}</pre>
                    </div>
                    
                    <div class="response">
                        <h4>Response Success:</h4>
                        <pre>{
  "success": true,
  "message": "User berhasil dihapus",
  "data": {
    "id": 2
  }
}</pre>
                    </div>
                </div>
                
                <!-- Get Users Endpoint -->
                <div class="endpoint">
                    <h3>👥 Get Semua Users</h3>
                    <span class="method get">GET</span>
                    <div class="url">/get_users.php</div>
                    
                    <div class="response">
                        <h4>Response Success:</h4>
                        <pre>{
  "success": true,
  "message": "Data users berhasil diambil",
  "data": [
    {
      "id": 1,
      "username": "admin",
      "created_at": "2024-12-03 10:00:00"
    },
    {
      "id": 2,
      "username": "user1",
      "created_at": "2024-12-03 10:15:00"
    }
  ]
}</pre>
                    </div>
                </div>
                
                <h2 style="margin-top: 40px;">🔗 Base URL</h2>
                <div class="url">http://localhost/inventaris_api</div>
                
                <h2 style="margin-top: 40px;">📝 Default Credentials</h2>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Username</th>
                        <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Password</th>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 10px;">admin</td>
                        <td style="border: 1px solid #ddd; padding: 10px;">admin123</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 10px;">user1</td>
                        <td style="border: 1px solid #ddd; padding: 10px;">user123</td>
                    </tr>
                </table>
                
                <div class="info-box" style="margin-top: 40px;">
                    <strong>💡 Tips:</strong> Gunakan Postman atau REST Client untuk testing API
                </div>
            </div>
            
            <footer>
                <p>Inventaris App API © 2024 | Created with PHP & MySQL</p>
            </footer>
        </div>
    </body>
    </html>
    <?php
}
?>
