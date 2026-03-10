<?php
session_start();
include('config.php');

// Ensure a user is logged in
if (!isset($_SESSION['loggedin']) || !isset($_SESSION['user_id']) || !isset($_SESSION['user_type'])) {
    echo json_encode(['count' => 0, 'notifications' => []]);
    exit();
}

$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];

// Fetch unread notifications for the current user
$sql = "SELECT * FROM notifications WHERE user_id = ? AND user_type = ? AND is_read = 0 ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $user_type);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

// Get the total count of unread notifications
$count_sql = "SELECT COUNT(*) as unread_count FROM notifications WHERE user_id = ? AND user_type = ? AND is_read = 0";
$count_stmt = $conn->prepare($count_sql);
$count_stmt->bind_param("is", $user_id, $user_type);
$count_stmt->execute();
$count_result = $count_stmt->get_result()->fetch_assoc();
$unread_count = $count_result['unread_count'];

$stmt->close();
$count_stmt->close();
$conn->close();

// Set content type to JSON and output the data
header('Content-Type: application/json');
echo json_encode(['count' => $unread_count, 'notifications' => $notifications]);