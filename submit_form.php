<?php
session_start();
include('config.php');

// Protect this script: only logged-in jobseekers can submit
if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'jobseeker' || !isset($_SESSION['user_id'])) {
    die("Access Denied. Please log in as a job seeker to apply.");
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the logged-in user's ID from the session
    $jobseeker_id = $_SESSION['user_id'];

    // Get the rest of the data from the form
    $applicant_name = mysqli_real_escape_string($conn, $_POST['applicant_name']);
    $email_id = mysqli_real_escape_string($conn, $_POST['email_id']);
    $job_id = mysqli_real_escape_string($conn, $_POST['job_id']);
    $job_experience = mysqli_real_escape_string($conn, $_POST['job_experience']);
    $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
    $job_title = mysqli_real_escape_string($conn, $_POST['job_title']);

    // Handle file upload for resume
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
        $resume_tmp_name = $_FILES['resume']['tmp_name'];
        $resume_new_name = uniqid('', true) . '.' . pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION);
        $resume_destination = 'Uploads/' . $resume_new_name;

        if (move_uploaded_file($resume_tmp_name, $resume_destination)) {
            // SQL query to insert the application with the jobseeker's ID
            $sql = "INSERT INTO applications (job_id, jobseeker_id, applicant_name, email_id, job_experience, resume, company_name, job_title, Status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'NA')";

            $stmt = $conn->prepare($sql);
            if ($stmt === false) {
                die("SQL Prepare Failed: " . $conn->error);
            }

            $stmt->bind_param("iissssss", $job_id, $jobseeker_id, $applicant_name, $email_id, $job_experience, $resume_new_name, $company_name, $job_title);

            if ($stmt->execute()) {
                // Create notification for the EMPLOYER
                $job_info_query = "SELECT employer_id FROM jobs WHERE id = ?";
                $job_info_stmt = $conn->prepare($job_info_query);
                $job_info_stmt->bind_param("i", $job_id);
                $job_info_stmt->execute();
                $job_info_result = $job_info_stmt->get_result();

                if ($job_info_result->num_rows > 0) {
                    $job_row = $job_info_result->fetch_assoc();
                    $employer_id = $job_row['employer_id'];

                    if (!empty($employer_id)) {
                        $message = "New application from " . htmlspecialchars($applicant_name) . " for " . htmlspecialchars($job_title);
                        $link = "Dashboard/index.php";

                        $notif_sql = "INSERT INTO notifications (user_id, user_type, message, link) VALUES (?, 'employer', ?, ?)";
                        $notif_stmt = $conn->prepare($notif_sql);
                        $notif_stmt->bind_param("iss", $employer_id, $message, $link);
                        $notif_stmt->execute();
                        $notif_stmt->close();
                    }
                }
                $job_info_stmt->close();

                header("Location:index.php");
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error uploading resume.";
        }
    } else {
        echo "No resume uploaded or an error occurred during upload.";
    }
}
$conn->close();
?>