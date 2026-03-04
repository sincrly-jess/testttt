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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $bio = trim($_POST['bio'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $user_id = $_SESSION['user_id'];

    // Validate bio length
    if (strlen($bio) > 300) {
        echo json_encode([
            "success" => false,
            "message" => "Bio must be 300 characters or less."
        ]);
        exit();
    }

    // Get current username from database
    $currentUserQuery = $conn->prepare("SELECT username FROM users WHERE id = ?");
    $currentUserQuery->bind_param("i", $user_id);
    $currentUserQuery->execute();
    $currentUserResult = $currentUserQuery->get_result();
    $currentUser = $currentUserResult->fetch_assoc();
    $currentUsername = $currentUser['username'];
    $currentUserQuery->close();

    // Username validation logic
    if (!empty($username) && $username !== $currentUsername) {

        // Check if username already exists for another user
        $check = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $check->bind_param("si", $username, $user_id);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            echo json_encode([
                "success" => false,
                "message" => "Username already taken."
            ]);
            exit();
        }

        $check->close();
    } else {
        // If username is empty or same as current, keep old username
        $username = $currentUsername;
    }

    // Update profile
    $stmt = $conn->prepare("UPDATE users SET bio = ?, username = ? WHERE id = ?");
    $stmt->bind_param("ssi", $bio, $username, $user_id);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Profile updated successfully!"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Failed to update profile."
        ]);
    }

    $stmt->close();
}
?>