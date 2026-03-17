<?php
session_start();
include 'db.php';

// Only logged-in users can create events
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title        = $_POST['title'];
    $description  = $_POST['description'];
    $date         = $_POST['date']; // DATETIME (Y-m-d H:i:s or HTML datetime-local)
    $participants = $_POST['participants'] ?? '';
    $zoom_link    = $_POST['zoom_link'];

    // Host is the logged-in user
    $host = $_SESSION['user_name'];

    // Generate Room ID like MUS123
    function generateRoomId() {
        return "MUS" . rand(100, 999);
    }

    // Ensure unique room_id
    do {
        $room_id = generateRoomId();
        $check   = $conn->prepare("SELECT id FROM mushayara WHERE room_id = ?");
        $check->bind_param("s", $room_id);
        $check->execute();
        $result = $check->get_result();
    } while ($result->num_rows > 0);
    $check->close();

    $stmt = $conn->prepare("INSERT INTO mushayara (room_id, title, description, date, host, participants, zoom_link) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $room_id, $title, $description, $date, $host, $participants, $zoom_link);

    if ($stmt->execute()) {
        echo "<h2>Event created successfully!</h2>";
        echo "<p><strong>Event Title:</strong> " . htmlspecialchars($title) . "</p>";
        echo "<p><strong>Host:</strong> " . htmlspecialchars($host) . "</p>";
        echo "<p><strong>Room ID:</strong> <code>" . htmlspecialchars($room_id) . "</code></p>";
        echo "<p><strong>Zoom Link:</strong> <a href='" . htmlspecialchars($zoom_link) . "' target='_blank'>Join Zoom</a></p>";
        echo "<p><a href=\"../events.php\">Go to Events List</a></p>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
