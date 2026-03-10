<?php
session_start();
include('config.php');

// These 'use' statements still declare the classes you intend to use
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// --- Manual Include Method ---
// Remove the Composer autoloader
// require 'vendor/autoload.php';

// Manually include the necessary PHPMailer files
// The path must be correct relative to your forgot_password.php file
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Invalid email address provided.');
    }

    // ... (The rest of your code for checking the user is the same)
    $user_type = null;
    $stmt = $conn->prepare("SELECT id FROM jobseeker WHERE email_id = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $user_type = 'jobseeker';
    } else {
        $stmt_emp = $conn->prepare("SELECT id FROM employer WHERE email_id = ?");
        $stmt_emp->bind_param("s", $email);
        $stmt_emp->execute();
        if ($stmt_emp->get_result()->num_rows > 0) {
            $user_type = 'employer';
        }
    }

    if ($user_type) {
        $token = bin2hex(random_bytes(32));
        $expires = time() + 1800;

        $stmt_insert = $conn->prepare("INSERT INTO password_resets (email, token, expires) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE token = VALUES(token), expires = VALUES(expires)");
        $stmt_insert->bind_param("ssi", $email, $token, $expires);
        $stmt_insert->execute();

        // The PHPMailer implementation code itself does not change
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'nethelpteamt@gmail.com';
            $mail->Password   = 'lhccpjewnezqltad';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('no-reply@your-domain.com', 'Recruit');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Your Password Reset Request';

            $reset_link = "http://localhost/recurit-master/reset_password.php?token=" . $token;
            $mail->Body    = "<p>Please click the link to reset your password: <a href='$reset_link'>Reset Password</a></p>";

            $mail->send();
            echo 'A password reset link has been sent to your email address.';
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo 'No user found with that email address.';
    }

    $conn->close();
}
