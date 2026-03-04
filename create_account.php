<?php
session_start();
require __DIR__ . "/../db.php";

header("Content-Type: application/json");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(["success" => false, "message" => "You need to log in."]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $friend_id = trim($_POST['friend_id'] ?? '');
    $user_id = $_SESSION['user_id'];

    if (empty($friend_id)) {
        echo json_encode(["success" => false, "message" => "Friend ID required"]);
        exit();
    }

    // Prevent adding yourself
    if ($friend_id == $user_id) {
        echo json_encode(["success" => false, "message" => "You cannot friend yourself"]);
        exit();
    }
    
    //check if user is real
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $stmt->bind_param("i", $friend_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(["success" => false, "message" => "User does not exist"]);
        exit();
    }
    
    //Sort id's so that there is only one entry in the db
    $lower_id = min($user_id, $friend_id);
    $higher_id = max($user_id, $friend_id);

    //check if request already exists
    $stmt = $conn->prepare("
        SELECT * FROM friends 
        WHERE user_id = ? 
        AND friend_id = ?
    ");
    $stmt->bind_param("ii", $lower_id, $higher_id);
    $stmt->execute();
    $result = $stmt->get_result();

    //request already accepts, if request is from reciever, accept request
    if ($result->num_rows > 0) {

        $friend_request = $result->fetch_assoc();

        // If current user is NOT the sender → accept request
        if ($friend_request['receiver_id'] == $user_id &&
            $friend_request['status'] === 'pending') {

            $update = $conn->prepare("
                UPDATE friends 
                SET status = 'accepted'
                WHERE user_id = ?
                AND friend_id = ?
            ");

            $update->bind_param("ii", $lower_id, $higher_id);
            $update->execute();

            echo json_encode([
                "success" => true,
                "message" => "Friend request accepted"
            ]);
            exit();
        }

        echo json_encode([
            "success" => false,
            "message" => "Friend request already exists"
        ]);
        exit();
    }

    //create new friend request
    $stmt = $conn->prepare("
        INSERT INTO friends 
        (user_id, friend_id, sender_id, receiver_id, status)
        VALUES (?, ?, ?, ?, 'pending')
    ");

    $stmt->bind_param(
        "iiii",
        $lower_id,
        $higher_id,
        $user_id,
        $friend_id
    );

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Friend request sent"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Database insert failed"
        ]);
    }

    exit();
}
?>