<?php
session_start(); // Start the session
// If user is already fully logged in, redirect them
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: index.php"); // Or jobseeker dashboard
    exit();
}

// If user has an OTP session active but isn't logged in (abandoned OTP),
// clear sensitive/partial registration data to allow a fresh start.
if (isset($_SESSION['otp']) && isset($_SESSION['email']) && (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] === false)) {
    unset($_SESSION['otp']);
    unset($_SESSION['hashed_password']);
    // Potentially unset other temp data like full_name, title if they shouldn't persist.
}
include('config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $phone = isset($_POST['phone']) ? mysqli_real_escape_string($conn, $_POST['phone']) : '';
    $about_me = isset($_POST['about_me']) ? mysqli_real_escape_string($conn, $_POST['about_me']) : '';
    // Validate email format (must be username@gmail.com)
    if (!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/', $email)) {
        die("Error: Email must be in the format username@gmail.com");
    }

    // Check if email already exists
    $email_check_sql = "SELECT id FROM jobseeker WHERE email_id = ?";
    $email_check_stmt = $conn->prepare($email_check_sql);
    $email_check_stmt->bind_param("s", $email);
    $email_check_stmt->execute();
    $email_check_stmt->store_result();

    if ($email_check_stmt->num_rows > 0) {
        $_SESSION['registration_error'] = "Job seeker account with this email already exists. Please use a different email or login.";
        $email_check_stmt->close();
        $conn->close();
        // Redirect back to index.php
        header("Location: index.php?open_modal=jobseekerRegistrationModal&email_attempt=" . urlencode($email));
        exit();
    }

    $email_check_stmt->close();

    // Generate OTP
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['email'] = $email;
    $_SESSION['full_name'] = $full_name;
    $_SESSION['title'] = $title;
    $_SESSION['hashed_password'] = $hashed_password;
    $_SESSION['phone'] = $phone;
    $_SESSION['about_me'] = $about_me;

    // Send OTP via email using Gmail SMTP
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'nethelpteamt@gmail.com'; // Your Gmail email
        $mail->Password = 'lhccpjewnezqltad'; // Use App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('your-email@gmail.com', 'Recruit'); // Sender
        $mail->addAddress($email); // Recipient
        $mail->Subject = 'OTP Verification for Jobseeker Registration';
        $mail->Body = "Dear Candidate,\n\nYour OTP for registration is: $otp\n\nPlease enter this OTP to verify your email and complete registration.\n\nRegards,\nRecruit";

        $mail->send();
        header("Location: jobseeker_verify_otp.php"); // Redirect to OTP verification page
        exit();
    } catch (Exception $e) {
        echo "Error sending OTP: " . $mail->ErrorInfo;
    }

    $conn->close();
}
