<?php
session_start();
require __DIR__ . "/../db.php";

header("Content-Type: application/json");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode([
        "success" => false,
        "message" => "You need to log in."
    ]);
    exit();
}

// Only allow GET
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT 
        f.sender_id,
        u.username
    FROM friends f
    JOIN users u ON f.sender_id = u.id
    WHERE f.receiver_id = ?
    AND f.status = 'pending'
    ORDER BY u.username ASC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$requests = [];

while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}

echo json_encode([
    "success" => true,
    "requests" => $requests
]);