<?php
header('Content-Type: application/json'); // JSON output
include '../db.php'; // database connection

// Get POST data
$name  = $_POST['name'] ?? null;
$phone = $_POST['phone'] ?? null;

if (!$name) {
    echo json_encode([
        'success' => false,
        'error' => 'name is required'
    ]);
    exit;
}

// Prepare SQL to avoid SQL injection
$stmt = $conn->prepare("INSERT INTO items (name, phone) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $phone);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'data' => [
            'id' => $stmt->insert_id
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'insert failed'
    ]);
}
?>