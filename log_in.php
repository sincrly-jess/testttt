<?php
session_start();
require __DIR__ . "/../db.php";

header('Content-Type: application/json');

// Default response
$response = [
    "success" => false,
    "message" => ""
];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
    exit();
}

// Get inputs safely
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$new_password = $_POST['new_password'] ?? '';

/*
--------------------------------
VALIDATION
--------------------------------
*/

// Empty fields
if ($username === "" || $email === "" || $password === "" || $new_password === "") {
    echo json_encode([
        "success" => false,
        "message" => "Please fill out all fields."
    ]);
    exit();
}

// Password match
if ($password !== $new_password) {
    echo json_encode([
        "success" => false,
        "message" => "Passwords do not match."
    ]);
    exit();
}

// Email validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid email format."
    ]);
    exit();
}

/*
--------------------------------
CHECK IF USER EXISTS
--------------------------------
*/

$checkStmt = $conn->prepare(
    "SELECT id FROM users WHERE username = ? OR email = ?"
);

$checkStmt->bind_param("ss", $username, $email);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Username or email already exists."
    ]);
    exit();
}

$checkStmt->close();

/*
--------------------------------
CREATE USER
--------------------------------
*/

// Hash password (automatic salt included)
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (username, email, password) VALUES (?, ?, ?)"
);

$stmt->bind_param("sss", $username, $email, $hashedPassword);

if ($stmt->execute()) {

    // Store session data
    $_SESSION['loggedin'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['user_id'] = $stmt->insert_id;

    echo json_encode([
        "success" => true,
        "message" => "Account created successfully."
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Database error. Try again later."
    ]);
}

$stmt->close();
exit();
?>