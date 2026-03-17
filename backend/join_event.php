<?php
session_start();
include 'db.php';

// Only logged-in users can join
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room = $_POST['room'];
    $role = $_POST['role'];

    // Force host role only if this user is actually the event host
    if ($role === 'Host') {
        // Validate if this user is the host of this room
        $stmt = $conn->prepare("SELECT host FROM mushayara WHERE room_id = ?");
        $stmt->bind_param("s", $room);
        $stmt->execute();
        $res = $stmt->get_result();
        $event = $res->fetch_assoc();
        $stmt->close();

        if (!$event || $event['host'] !== $_SESSION['user_name']) {
            // Not allowed to be host
            $role = 'Audience';
        }
    }

    $user_id  = $_SESSION['user_id'];
    $username = $_SESSION['user_name'];

    // Check if user already joined this room
    $check = $conn->prepare("SELECT id FROM participants WHERE user_id = ? AND room_id = ?");
    $check->bind_param("is", $user_id, $room);
    $check->execute();
    $checkRes = $check->get_result();

    if ($checkRes->num_rows == 0) {
        $check->close();
        $stmt = $conn->prepare("INSERT INTO participants (user_id, username, role, room_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $username, $role, $room);
        $stmt->execute();
        $stmt->close();
    } else {
        $check->close();
    }

    // Redirect to live page
    header("Location: ../live.php?room=" . urlencode($room));
    exit();
}
?>
