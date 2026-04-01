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

$conn = getDBConnection();

// VULNERABILITY: Username Enumeration
// Check if username exists first
$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    // Username exists - check password
    $user = $result->fetch_assoc();
    
    // Verify password (base64 encoded)
    if (base64_decode($user['password']) === $password) {
        // Both username and password are correct
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        echo json_encode([
            'success' => true,
            'message' => 'Giriş başarılı! Yönlendiriliyorsunuz...',
            'redirect' => '/lab5/profile.php'
        ]);
    } else {
        // Username exists but password is wrong
        // VULNERABILITY: Different error message reveals username exists
        echo json_encode([
            'success' => false,
            'message' => 'Parola hatalı!'
        ]);
    }
} else {
    // Username does not exist
    // VULNERABILITY: Different error message reveals username doesn't exist
    echo json_encode([
        'success' => false,
        'message' => 'Kullanıcı adı veya parola hatalı!'
    ]);
}

$stmt->close();
$conn->close();

