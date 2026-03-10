<?php
session_start(); // Start the session
// If user is already fully logged in, redirect them
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: index.php"); // Or employer dashboard
    exit();
}

// If user has an OTP session active but isn't logged in (abandoned OTP),
// clear sensitive/partial registration data to allow a fresh start.
if (isset($_SESSION['otp']) && isset($_SESSION['email']) && (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] === false)) {
    unset($_SESSION['otp']);
    unset($_SESSION['hashed_password']);
    // Potentially unset other temp data if it shouldn't persist for a new attempt
    // e.g., unset($_SESSION['full_name']); unset($_SESSION['title']); etc.
    // For now, clearing OTP and hashed_password is most critical for this specific bug.
    // You might decide to also unset $_SESSION['logo'] if the previous upload attempt shouldn't carry over.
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
    $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
    $company_address = mysqli_real_escape_string($conn, $_POST['company_address']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    // Validate email format (username@companyname.com)
    if (!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email)) {
        die("Error: Email must be in the format username@companyname.com");
    }

    // Extract domain from email
    $email_parts = explode('@', $email);
    $email_domain = strtolower($email_parts[1]);
    $company_domain = strtolower(str_replace(' ', '', $company_name)) . '.com';

    // Check if email domain matches company name
    if ($email_domain !== $company_domain) {
        die("Error: Email domain must match your company name (e.g., username@" . str_replace(' ', '', $company_name) . ".com)");
    }

    // Check if email already exists
    $email_check_sql = "SELECT id FROM employer WHERE email_id = ?";
    $email_check_stmt = $conn->prepare($email_check_sql);
    $email_check_stmt->bind_param("s", $email);
    $email_check_stmt->execute();
    $email_check_stmt->store_result();

    if ($email_check_stmt->num_rows > 0) {
        $_SESSION['registration_error'] = "Employer account with this email already exists. Please use a different email or login.";
        $email_check_stmt->close();
        $conn->close();
        // Redirect back to index.php (or wherever your modal is displayed)
        // and tell it which modal to try and open
        header("Location: index.php?open_modal=employerRegistrationModal&email_attempt=" . urlencode($email));
        exit();
    }

    $email_check_stmt->close();

    // File upload handling

    $logo_filename_for_session = null; // Initialize: This will store the filename if uploaded, or remain null

    // Check if a file was actually submitted for the 'company_logo' input
    if (isset($_FILES['company_logo']) && $_FILES['company_logo']['error'] !== UPLOAD_ERR_NO_FILE) {
        // A file was submitted (or an attempt was made to submit one).
        // Now, check if the upload was successful or if there was a specific error.

        if ($_FILES['company_logo']['error'] === UPLOAD_ERR_OK) {
            // File was uploaded successfully to the temporary directory. Proceed with validation.
            $file_tmp = $_FILES['company_logo']['tmp_name'];
            $file_name = $_FILES['company_logo']['name']; // Original filename
            $file_size = $_FILES['company_logo']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            $max_file_size = 2 * 1024 * 1024; // 2MB limit (adjust as needed)

            if (!in_array($file_ext, $allowed_extensions)) {
                $_SESSION['registration_error'] = "Invalid logo file type. Allowed: JPG, JPEG, PNG, GIF.";
                // It's better to redirect back to the form to show the error.
                // Assuming your registration form is in user_modal.php shown on index.php:
                header("Location: index.php?show_employer_reg=true"); // Add a query param to re-open modal
                exit();
            }

            if ($file_size > $max_file_size) {
                $_SESSION['registration_error'] = "Logo file is too large. Maximum size is 2MB.";
                header("Location: index.php?show_employer_reg=true");
                exit();
            }

            $uploads_dir = 'Uploads/'; // Ensure this directory exists and is writable by the web server
            if (!is_dir($uploads_dir)) {
                if (!mkdir($uploads_dir, 0777, true)) { // Attempt to create it
                    $_SESSION['registration_error'] = "Server error: Could not create uploads directory. Please check permissions.";
                    header("Location: index.php?show_employer_reg=true");
                    exit();
                }
            }
            if (!is_writable($uploads_dir)) {
                $_SESSION['registration_error'] = "Server error: Uploads directory is not writable. Please check permissions.";
                header("Location: index.php?show_employer_reg=true");
                exit();
            }

            $generated_filename = uniqid('logo_', true) . '.' . $file_ext;
            $destination = $uploads_dir . $generated_filename;

            if (move_uploaded_file($file_tmp, $destination)) {
                $logo_filename_for_session = $generated_filename; // Store the new unique filename
            } else {
                $_SESSION['registration_error'] = "Failed to save the uploaded logo. Please try again.";
                header("Location: index.php?show_employer_reg=true");
                exit();
            }
        } else {
            // A file was submitted, but an error occurred during the upload process itself
            // (e.g., UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE, UPLOAD_ERR_PARTIAL, etc.)
            $upload_errors = [
                UPLOAD_ERR_INI_SIZE => "The uploaded logo exceeds the server's maximum upload size.",
                UPLOAD_ERR_FORM_SIZE => "The uploaded logo exceeds the form's maximum upload size.",
                UPLOAD_ERR_PARTIAL => "The logo was only partially uploaded.",
                // UPLOAD_ERR_NO_FILE is handled by the outer if, so not needed here
                UPLOAD_ERR_NO_TMP_DIR => "Missing a temporary folder for uploads.",
                UPLOAD_ERR_CANT_WRITE => "Failed to write logo to disk.",
                UPLOAD_ERR_EXTENSION => "A PHP extension stopped the logo upload.",
            ];
            $error_code = $_FILES['company_logo']['error'];
            $error_message = $upload_errors[$error_code] ?? "An unknown error occurred while uploading the logo.";

            $_SESSION['registration_error'] = $error_message;
            header("Location: index.php?show_employer_reg=true"); // Redirect back
            exit();
        }
    }
    // If no file was selected by the user (i.e., $_FILES['company_logo']['error'] was UPLOAD_ERR_NO_FILE),
    // the code inside the main 'if' block above is skipped.
    // In this case, $logo_filename_for_session will remain `null` as initialized.

    // This part comes AFTER the logo handling:
    // Generate OTP
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['email'] = $email; // Assuming $email is defined and validated before this block
    $_SESSION['full_name'] = $full_name; // Assuming $full_name is defined
    $_SESSION['title'] = $title; // Assuming $title is defined
    $_SESSION['company_name'] = $company_name; // Assuming $company_name is defined
    $_SESSION['company_address'] = $company_address; // Assuming $company_address is defined
    $_SESSION['hashed_password'] = $hashed_password; // Assuming $hashed_password is defined
    $_SESSION['logo'] = $logo_filename_for_session; // This will be the filename or null


    // Send OTP via email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'nethelpteamt@gmail.com'; // Your Gmail email
        $mail->Password = 'lhccpjewnezqltad'; // Use App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('your-email@gmail.com', 'Recruit');
        $mail->addAddress($email);
        $mail->Subject = 'OTP Verification for Employer Registration';
        $mail->Body = "Dear Employer,\n\nYour OTP for registration is: $otp\n\nPlease enter this OTP to verify your email and complete registration.\n\nRegards,\nRecruit";

        $mail->send();
        header("Location: verify_otp.php"); // Redirect to OTP verification
        exit();
    } catch (Exception $e) {
        echo "Error sending OTP: " . $mail->ErrorInfo;
    }
}
