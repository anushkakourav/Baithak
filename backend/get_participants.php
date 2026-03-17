<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

$room = $_GET['room'] ?? '';

if ($room === '') {
    echo json_encode([]);
    exit();
}

$stmt = $conn->prepare("SELECT username, role, joined_at FROM participants WHERE room_id = ? ORDER BY joined_at ASC");
$stmt->bind_param("s", $room);
$stmt->execute();
$result = $stmt->get_result();

$participants = [];
while ($row = $result->fetch_assoc()) {
    $participants[] = $row;
}
$stmt->close();

echo json_encode($participants);
