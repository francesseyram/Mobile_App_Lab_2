<?php
// db.php
$host = 'localhost';       // usually 'localhost'
$db   = 'mobileapps_2026B_frances_fiahagbe';     
$user = 'frances.fiahagbe';            // your MySQL username
$pass = 'Janelle_2004';                

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    // Stop execution and return JSON error
    die(json_encode([
        'success' => false,
        'error' => 'Database connection failed: ' . $conn->connect_error
    ]));
}
?>