<?php
header('Content-Type: application/json'); // JSON output
include '../db.php'; // database connection

// Get POST data
$id = $_POST['id'] ?? null;

if (!$id) {
    echo json_encode([
        'success' => false,
        'error' => 'id is required'
    ]);
    exit;
}

// Prepare SQL to prevent SQL injection
$stmt = $conn->prepare("DELETE FROM items WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'delete failed'
    ]);
}
?>