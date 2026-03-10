<?php
session_start();
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');

$response = ['skills' => []];
$jobseeker = $_SESSION['full_name'] ?? '';

if (!empty($jobseeker)) {
    $sql = "SELECT skill FROM verified_skills WHERE jobseeker = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $jobseeker);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $response['skills'][] = $row['skill'];
    }
    $stmt->close();
}

$conn->close();
echo json_encode($response);
?>