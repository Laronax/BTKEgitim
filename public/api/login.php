<?php
session_start();
require_once __DIR__ . '/../../src/db.php';

header('Content-Type: application/json');

// Get JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data || !isset($data['username']) || !isset($data['password'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Kullanıcı adı ve şifre gerekli!'
    ]);
    exit;
}

$username = $data['username'];
$password = $data['password'];
// VULNERABILITY: Privilege parameter is directly used without validation
// This should be retrieved from database based on user, not from request
$privilege = isset($data['privilege']) ? $data['privilege'] : 'user';

$conn = getDBConnection();

// Check user credentials
$stmt = $conn->prepare("SELECT id, username, password, privilege FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    // Verify password (base64 encoded)
    if (base64_decode($user['password']) === $password) {
        // VULNERABILITY: Using privilege from request instead of database
        // The attacker can modify the AJAX request to set privilege to 'admin'
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['privilege'] = $privilege; // Using request privilege instead of $user['privilege']
        
        if ($privilege === 'admin') {
            echo json_encode([
                'success' => true,
                'message' => 'Admin olarak giriş yapıldı! Yönlendiriliyorsunuz...',
                'redirect' => '/lab1/admin.php'
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'message' => 'Kullanıcı olarak giriş yapıldı! Yönlendiriliyorsunuz...',
                'redirect' => '/lab1/dashboard.php'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Kullanıcı adı veya şifre hatalı!'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Kullanıcı adı veya şifre hatalı!'
    ]);
}

$stmt->close();
$conn->close();
