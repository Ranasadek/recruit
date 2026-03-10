<?php
session_start();

require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$skill = $data['skill'] ?? '';
$final_score = $data['final_score'] ?? 0;
$jobseeker = $_SESSION['full_name'] ?? '';

// Basic validation
if (empty($jobseeker) || empty($skill)) {
    echo json_encode(['success' => false, 'error' => 'Missing jobseeker or skill.']);
    exit;
}

// === LOGIC TO PREVENT DUPLICATES START ===

// 1. Check if the user has already taken a test for this skill
$check_sql = "SELECT id FROM verified_skills WHERE jobseeker = ? AND skill = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ss", $jobseeker, $skill);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows > 0) {
    // A record already exists, do not insert a new one.
    echo json_encode(['success' => true, 'message' => 'Skill already recorded for this user.']);
    $check_stmt->close();
    $conn->close();
    exit;
}
$check_stmt->close();

// 2. If no record exists, proceed with inserting the new score
$insert_stmt = $conn->prepare("INSERT INTO verified_skills (jobseeker, skill, final_score) VALUES (?, ?, ?)");
$insert_stmt->bind_param("ssi", $jobseeker, $skill, $final_score);

if ($insert_stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $insert_stmt->error]);
}

$insert_stmt->close();
$conn->close();
// === LOGIC TO PREVENT DUPLICATES END ===
?>