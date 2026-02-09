<?php
header('Content-Type: application/json'); // always JSON output
include '../db.php'; // database connection

// Get the ID from the URL query parameter
$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode([
        'success' => false,
        'error' => 'id is required'
    ]);
    exit;
}

// Prepare SQL query to prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM items WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$item = $result->fetch_assoc();

if ($item) {
    echo json_encode([
        'success' => true,
        'data' => $item
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'not found'
    ]);
}
?>