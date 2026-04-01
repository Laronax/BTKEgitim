<?php
// Database configuration
define('DB_HOST', 'mysql');
define('DB_NAME', 'burp_lab');
define('DB_USER', 'labuser');
define('DB_PASS', 'labpass');

// Create database connection
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $conn->set_charset("utf8mb4");
        return $conn;
    } catch (Exception $e) {
        die("Database connection error: " . $e->getMessage());
    }
}

