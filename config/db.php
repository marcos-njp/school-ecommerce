<?php
// Centralized Database Connection
$host = 'localhost';
$db   = 'ecommerce';
$user = 'root';
$pass = ''; // Default WAMP password is empty

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed: " . $conn->connect_error]);
    exit();
}
?>