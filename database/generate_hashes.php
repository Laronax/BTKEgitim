<?php
// This script generates base64 encoded passwords for the database
// Run: php database/generate_hashes.php

$password = 'testpass123';
$encoded = base64_encode($password);

echo "Password: $password\n";
echo "Base64: $encoded\n\n";

// Verify it works
if (base64_decode($encoded) === $password) {
    echo "✓ Base64 encoding verification successful!\n";
} else {
    echo "✗ Base64 encoding verification failed!\n";
}

// Generate SQL update statement
echo "\nSQL to update users:\n";
echo "UPDATE users SET password = '$encoded' WHERE username IN ('testuser', 'admin');\n";

