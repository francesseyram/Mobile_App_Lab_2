<?php
header('Content-Type: application/json'); 

include '../db.php'; // include the database connection

// SQL query to fetch all records
$sql = "SELECT * FROM items";
$result = $conn->query($sql);

$data = [];

// Fetch all rows as associative arrays
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

// Return JSON response
echo json_encode([
    'success' => true,
    'data' => $data
]);
?>