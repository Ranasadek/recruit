<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

// Redirect if the session is not properly set up
if (!isset($_SESSION['otp']) || !isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];
$message = ""; // Initialize the message variable

// This block only runs if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- Logic for resending the OTP ---
    if (isset($_POST['resend_otp'])) {
        $new_otp = rand(100000, 999999);
        $_SESSION['otp'] = $new_otp; // Update session with the new OTP

        $mail = new PHPMailer(true);
        try {
            // Your existing PHPMailer settings for sending email
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'nethelpteamt@gmail.com';
            $mail->Password = 'lhccpjewnezqltad';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->setFrom('no-reply@recruit.com', 'Recruit');
            $mail->addAddress($email);
            $mail->Subject = 'Your New OTP for Recruit Employer Registration';
            $mail->Body = "Dear Employer,\n\nYour new OTP for registration is: $new_otp\n\nPlease enter this OTP to complete your registration.\n\nRegards,\nRecruit";
            $mail->send();
            $message = "A new OTP has been sent to your email.";
        } catch (Exception $e) {
            $message = "Error sending new OTP: " . $mail->ErrorInfo;
        }
    }

    // --- Logic for verifying the submitted OTP ---
    if (isset($_POST['verify_otp'])) {
        $entered_otp = $_POST['otp'];

        if ($entered_otp == $_SESSION['otp']) {
            // SUCCESS! OTP is correct. Now, save the employer to the database.
            include('config.php');

            $full_name = $_SESSION['full_name'];
            $title = $_SESSION['title'];
            $company_name = $_SESSION['company_name'];
            $company_address = $_SESSION['company_address'];
            $hashed_password = $_SESSION['hashed_password'];
            $logo = $_SESSION['logo'];
            $about_company = $_SESSION['about_company'] ?? '';

            $sql = "INSERT INTO employer (full_name, title, logo, company_name, company_address, email_id, password, about_company) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssss", $full_name, $title, $logo, $company_name, $company_address, $email, $hashed_password, $about_company);

            if ($stmt->execute()) {
                $new_employer_id = $stmt->insert_id;

                // Also create the employer_profile record
                $insertProfileSql = "INSERT INTO employer_profile (full_name, email, title, company_name, about_company) VALUES (?, ?, ?, ?, ?)";
                $insertProfileStmt = $conn->prepare($insertProfileSql);
                $insertProfileStmt->bind_param("sssss", $full_name, $email, $title, $company_name, $about_company);
                $insertProfileStmt->execute();
                $insertProfileStmt->close();

                // Log the employer in by setting the final session variables
                $_SESSION['loggedin'] = true;
                $_SESSION['user_type'] = 'employer';
                $_SESSION['user_id'] = $new_employer_id;

                // Unset temporary registration data
                unset($_SESSION['otp'], $_SESSION['hashed_password']);

                header("Location: index.php");
                exit();
            } else {
                $message = "Database Error: " . $stmt->error;
            }
            $stmt->close();
            $conn->close();

        } else {
            // FAILED: OTP is incorrect.
            $message = "Invalid OTP. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer OTP Verification</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f1f1;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background-color: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
        }

        h2 {
            margin-bottom: 24px;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 20px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: 10px;
        }

        button[name="verify_otp"] {
            background-color: #007bff;
            color: white;
            transition: background-color 0.2s;
        }

        button[name="verify_otp"]:hover {
            background-color: #0056b3;
        }

        button[name="resend_otp"] {
            background-color: #6c757d;
            color: white;
            transition: background-color 0.2s;
        }

        button[name="resend_otp"]:hover {
            background-color: #5a6268;
        }

        .message {
            margin-bottom: 12px;
            font-size: 14px;
            font-weight: 500;
        }

        .message.error {
            color: #dc3545;
        }

        .message.success {
            color: #28a745;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Enter OTP</h2>
        <p>An OTP has been sent to your work email: <strong><?php echo htmlspecialchars($email); ?></strong></p>

        <?php if (!empty($message)): ?>
            <p
                class="message <?php echo (strpos(strtolower($message), 'invalid') !== false || strpos(strtolower($message), 'error') !== false) ? 'error' : 'success'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <form method="post" action="verify_otp.php">
            <input type="text" name="otp" placeholder="Enter 6-Digit OTP" required pattern="\d{6}" maxlength="6">
            <button type="submit" name="verify_otp">Verify & Complete Registration</button>
        </form>
        <form method="post" action="verify_otp.php">
            <button type="submit" name="resend_otp">Resend OTP</button>
        </form>
    </div>
</body>

</html>