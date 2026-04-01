<?php
// Database password initialization script
// This ensures passwords are properly base64 encoded on container startup

// Adjust path based on where script is run from
if (file_exists(__DIR__ . '/../src/db.php')) {
    require_once __DIR__ . '/../src/db.php';
} elseif (file_exists('/var/www/src/db.php')) {
    require_once '/var/www/src/db.php';
} else {
    die("Cannot find db.php file\n");
}

$password = 'testpass123';
$encoded = base64_encode($password);

$conn = getDBConnection();

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username IN ('testuser', 'admin')");
$stmt->bind_param("s", $encoded);

if ($stmt->execute()) {
    echo "✓ Passwords initialized successfully!\n";
} else {
    echo "✗ Error initializing passwords: " . $conn->error . "\n";
}

$stmt->close();
$conn->close();
?>

