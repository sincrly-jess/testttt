<?php
session_start();

header('Content-Type: application/json');

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    echo json_encode([
        "logged_in" => true,
        "username" => $_SESSION['username'] ?? null,
        "user_id" => $_SESSION['user_id'] ?? null
    ]);
} else {
    echo json_encode([
        "logged_in" => false
    ]);
}
?>