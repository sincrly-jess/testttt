<?php
session_start();
require __DIR__ . "/../db.php";

header('Content-Type: application/json');

// Optional: require login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

// Get prefix from request (GET is typical for search)
$prefix = trim($_GET['prefix'] ?? '');

// Only allow GET
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);
    exit();
}

if ($prefix === '') {
    echo json_encode([]);
    exit();
}

try {
    $search = $prefix . "%";

    $stmt = $pdo->prepare("
        SELECT user_id, username
        FROM users
        WHERE username LIKE :search
        ORDER BY username ASC
        LIMIT 20
    ");

    $stmt->execute(['search' => $search]);

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($users);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error"]);
}