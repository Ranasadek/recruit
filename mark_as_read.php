<?php
session_start();
include('config.php');

// Ensure a user is logged in
if (!isset($_SESSION['loggedin']) || !isset($_SESSION['user_id']) || !isset($_SESSION['user_type'])) {
    exit();
}

$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];

// Mark all unread notifications for the user as read
$sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ? AND user_type = ? AND is_read = 0";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $user_type);
$stmt->execute();

$stmt->close();
$conn->close();

// Return a success response
echo json_encode(['success' => true]);