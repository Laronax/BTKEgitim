<?php
header('Content-Type: application/json');

// VULNERABILITY: No rate limiting or brute force protection
// Secret is hardcoded and can be found through brute force attacks
// No lockout mechanism, no CAPTCHA, no request throttling

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data || !isset($data['secret'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Secret değeri gerekli!'
    ]);
    exit;
}

$userSecret = $data['secret'];

// VULNERABILITY: Secret is hardcoded and simple
// Should use secure random values and proper validation
// Should implement rate limiting and lockout mechanisms
$correctSecret = '7342'; // 4-digit secret (0000-9999)

// Simple string comparison (vulnerable to timing attacks, but that's not the focus here)
if ($userSecret === $correctSecret) {
    echo json_encode([
        'success' => true,
        'message' => 'Tebrikler! Secret değerini buldunuz: ' . $correctSecret . '<br>Flag: BURP_LAB4_{' . md5($correctSecret) . '}'
    ]);
} else {
    // VULNERABILITY: Error message reveals information
    // Should give same response for all wrong attempts
    echo json_encode([
        'success' => false,
        'message' => 'Yanlış secret! Tekrar deneyin.'
    ]);
}

// No logging, no monitoring, no rate limiting
// Perfect for demonstrating brute force attacks with Burp Suite Intruder
?>

