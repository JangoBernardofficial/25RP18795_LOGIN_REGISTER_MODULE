<?php
// Database configuration
define('DB_HOST', 'db');
define('DB_NAME', '25RP18795_shareride_db');
define('DB_USER', 'root');
define('DB_PASSWORD', 'password');

// Create connection
function getDatabaseConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}
?>