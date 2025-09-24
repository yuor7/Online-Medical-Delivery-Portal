<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '375674');
define('DB_NAME', 'medical_delivery_system');

// Create database connection
function getDBConnection() {
    $host = 'localhost';
    $dbname = 'meddelivery';
    $username = 'root';
    $password = '';

    try {
        $conn = new mysqli($host, $username, $password, $dbname);
        
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8");
        return $conn;
    } catch (Exception $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Function to sanitize input
function sanitize($conn, $data) {
    return mysqli_real_escape_string($conn, strip_tags(trim($data)));
}

// Function to close database connection
function closeDBConnection($conn) {
    if ($conn) {
        $conn->close();
    }
}
?>
