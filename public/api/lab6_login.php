<?php
session_start();
require_once __DIR__ . '/../../src/db.php';

header('Content-Type: application/json');

// JSON input al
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

// Standart login kontrolü (ekstra zafiyet yok, odak Stored XSS'te)
$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Şifre kontrolü (base64 encoded)
    if (base64_decode($user['password']) === $password) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        echo json_encode([
            'success' => true,
            'message' => 'Giriş başarılı! Yorum sayfasına yönlendiriliyorsunuz...',
            'redirect' => '/lab6/comments.php'
        ]);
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


