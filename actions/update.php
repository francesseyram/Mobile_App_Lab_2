<?php
header('Content-Type: application/json'); // JSON output
include '../db.php'; // database connection

// Get POST data
$id    = $_POST['id'] ?? null;
$name  = $_POST['name'] ?? null;
$phone = $_POST['phone'] ?? null;

if (!$id) {
    echo json_encode([
        'success' => false,
        'error' => 'id is required'
    ]);
    exit;
}

// Prepare SQL to avoid SQL injection
$stmt = $conn->prepare("UPDATE items SET name = ?, phone = ? WHERE id = ?");
$stmt->bind_param("ssi", $name, $phone, $id);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'update failed'
    ]);
}
?>