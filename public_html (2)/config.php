<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'u925328211_gamer');  // Change this
define('DB_PASS', 'Aman123@f24tech24');  // Change this
define('DB_NAME', 'u925328211_gamer');

// Create connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>