<?php
session_start();
require '../config.php';

// Use the PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Manually include the necessary PHPMailer files
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

/**
 * Sends an email and creates an in-app notification for the job seeker.
 * @param mysqli $conn The database connection object.
 * @param int $application_id The ID of the application being updated.
 * @param string $new_status The new status ('Reviewed' or 'Rejected').
 */
function notify_jobseeker($conn, $application_id, $new_status)
{
    // Get the jobseeker's ID, email, name, and the job title
    $query = "SELECT a.jobseeker_id, a.email_id, a.applicant_name, j.job_title 
              FROM applications a 
              LEFT JOIN jobs j ON a.job_id = j.id 
              WHERE a.id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $application_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $app_data = $result->fetch_assoc();
        $jobseeker_id = $app_data['jobseeker_id'];
        $applicant_email = $app_data['email_id'];
        $applicant_name = $app_data['applicant_name'];
        $job_title = $app_data['job_title'] ?? 'the position you applied for';

        // 1. Create the in-app notification if a jobseeker ID exists
        if (!empty($jobseeker_id)) {
            $in_app_message = "Your application for '" . htmlspecialchars($job_title) . "' has been " . strtolower($new_status) . ".";
            $link = "jobseeker_profile.php";

            $notif_sql = "INSERT INTO notifications (user_id, user_type, message, link) VALUES (?, 'jobseeker', ?, ?)";
            $notif_stmt = $conn->prepare($notif_sql);
            $notif_stmt->bind_param("iss", $jobseeker_id, $in_app_message, $link);
            $notif_stmt->execute();
            $notif_stmt->close();
        }

        // 2. Prepare and send the status update email
        $email_subject = 'Update on your application for ' . $job_title;
        $email_body = '';

        if ($new_status === 'Reviewed') {
            $email_body = "Dear " . htmlspecialchars($applicant_name) . ",\n\nThis is to confirm that we have received your application for the " . htmlspecialchars($job_title) . " position. Our hiring team is now reviewing it.\n\nWe appreciate your interest and will be in touch if your qualifications match our needs.\n\nBest Regards,\nRecruit Hiring Team";
        } elseif ($new_status === 'Rejected') {
            $email_body = "Dear " . htmlspecialchars($applicant_name) . ",\n\nThank you for your interest in the " . htmlspecialchars($job_title) . " position. After careful consideration, we have decided to move forward with other candidates.\n\nWe wish you the best in your job search.\n\nBest Regards,\nRecruit Hiring Team";
        }

        if (!empty($email_body)) {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'nethelpteamt@gmail.com';
                $mail->Password = 'lhccpjewnezqltad';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;
                $mail->setFrom('no-reply@recruit.com', 'Recruit');
                $mail->addAddress($applicant_email, $applicant_name);
                $mail->isHTML(false);
                $mail->Subject = $email_subject;
                $mail->Body = $email_body;
                $mail->send();
            } catch (Exception $e) {
                error_log("Mailer Error for application ID {$application_id}: " . $mail->ErrorInfo);
            }
        }
    }
    $stmt->close();
}


// Main script execution
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $application_id = $_POST['application_id'] ?? null;
    $action = $_POST['action'] ?? null;

    if (!$application_id || !$action) {
        die("Invalid request.");
    }

    $sql = "";
    $new_status_for_notif = "";

    switch ($action) {
        case 'review':
            $sql = "UPDATE applications SET viewed = 1, Status = 'Reviewed' WHERE id = ?";
            $new_status_for_notif = "Reviewed";
            break;
        case 'schedule':
            header("Location: schedule_interview.php?id=$application_id");
            exit();
        case 'reject':
            $sql = "UPDATE applications SET viewed = 2, Status = 'Rejected' WHERE id = ?";
            $new_status_for_notif = "Rejected";
            break;
        case 'delete':
            $sql = "DELETE FROM applications WHERE id = ?";
            break;
        case 'cancel':
            header("Location:index.php");
            exit();
        default:
            die("Invalid action.");
    }

    if (!empty($sql)) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $application_id);

        if ($stmt->execute()) {
            if ($action === 'review' || $action === 'reject') {
                notify_jobseeker($conn, $application_id, $new_status_for_notif);
            }
            header("Location:index.php");
            exit();
        } else {
            echo "Error processing request: " . $stmt->error;
        }
        $stmt->close();
    }
}
$conn->close();
?>