<?php
// These two lines are essential for debugging. They will show you any PHP errors.
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include('config.php');

function display_message($title, $message, $is_error = false, $redirect_url = null, $redirect_delay = 5)
{
    $header_class = $is_error ? 'bg-danger text-white' : 'bg-success text-white';
    $redirect_meta_tag = '';
    if ($redirect_url) {
        $redirect_meta_tag = '<meta http-equiv="refresh" content="' . $redirect_delay . ';url=' . htmlspecialchars($redirect_url) . '">';
        $message .= '<br><br><small class="text-muted">You will be redirected in ' . $redirect_delay . ' seconds...</small>';
    }
    echo '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            ' . $redirect_meta_tag . '
            <title>' . htmlspecialchars($title) . '</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
            <style>
                body {
                    font-family: "Poppins", sans-serif; background-color: #f8f9fa; display: flex;
                    justify-content: center; align-items: center; height: 100vh; margin: 0;
                }
                .card {
                    border-radius: 0.75rem; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
                    border: none; width: 100%; max-width: 500px;
                }
                .card-header { border-radius: 0.75rem 0.75rem 0 0; padding: 1rem 1.5rem; font-weight: 600; }
                .card-body { padding: 2rem; }
            </style>
        </head>
        <body>
            <div class="card text-center">
                <div class="card-header ' . $header_class . '">' . htmlspecialchars($title) . '</div>
                <div class="card-body">
                    <p class="lead">' . $message . '</p>';
    if (!$redirect_url) {
        echo '<a href="index.php" class="btn btn-secondary mt-3">Go to Homepage</a>';
    }
    echo '</div></div></body></html>';
}

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND expires > ?");
    if ($stmt === false) {
        die("Database prepare error: " . $conn->error);
    }
    $current_time = time();
    $stmt->bind_param("si", $token, $current_time);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $email = $row['email'];

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $new_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $user_type = null;
            $modal_id = '';

            $stmt_check_user = $conn->prepare("SELECT id FROM jobseeker WHERE email_id = ?");
            $stmt_check_user->bind_param("s", $email);
            $stmt_check_user->execute();
            if ($stmt_check_user->get_result()->num_rows > 0) {
                $user_type = 'jobseeker';
                $modal_id = 'jobseekerRegistrationModal';
            } else {
                $stmt_check_emp = $conn->prepare("SELECT id FROM employer WHERE email_id = ?");
                $stmt_check_emp->bind_param("s", $email);
                $stmt_check_emp->execute();
                if ($stmt_check_emp->get_result()->num_rows > 0) {
                    $user_type = 'employer';
                    $modal_id = 'employerRegistrationModal';
                }
            }

            if ($user_type) {
                $table_to_update = ($user_type === 'jobseeker') ? 'jobseeker' : 'employer';
                $stmt_update = $conn->prepare("UPDATE {$table_to_update} SET password = ? WHERE email_id = ?");
                $stmt_update->bind_param("ss", $new_password, $email);
                $stmt_update->execute();
                $stmt_delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
                $stmt_delete->bind_param("s", $email);
                $stmt_delete->execute();
                $redirect_url = "index.php?open_modal={$modal_id}&view=login";
                display_message("Success!", "Your password has been updated. Returning to login...", false, $redirect_url, 3);
            } else {
                display_message("Error", "Could not find a user account to update.", true);
            }
        } else {
            // --- THIS BLOCK IS NOW FIXED ---
            // It will now correctly display the form when you click the link from your email.
            echo '
                <!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Reset Your Password</title>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
                    <style>
                        body {
                            font-family: "Poppins", sans-serif; background-color: #f8f9fa; display: flex;
                            justify-content: center; align-items: center; height: 100vh; margin: 0;
                        }
                        .card {
                            border-radius: 0.75rem; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
                            border: none; width: 100%; max-width: 500px;
                        }
                        .card-header {
                            background-color: #0056b3; color: #ffffff; border-radius: 0.75rem 0.75rem 0 0;
                            padding: 1rem 1.5rem; font-weight: 600; font-size: 1.25rem;
                        }
                        .card-body { padding: 2rem; }
                        .form-label { font-weight: 500; color: #003d7a; }
                        .form-control:focus {
                            border-color: #007bff; box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
                        }
                        .btn-primary {
                            background-color: #007bff; border-color: #007bff; padding: 0.6rem 1.2rem;
                            font-weight: 500; border-radius: 0.5rem;
                        }
                        .btn-primary:hover { background-color: #0056b3; border-color: #0056b3; }
                    </style>
                </head>
                <body>
                    <div class="card">
                        <div class="card-header text-center">Reset Your Password</div>
                        <div class="card-body">
                            <p class="text-muted text-center mb-4">Please enter your new password below.</p>
                            <form action="" method="POST">
                                <div class="mb-3">
                                    <label for="password" class="form-label">New Password</label>
                                    <input type="password" name="password" id="password" class="form-control" required>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Reset Password</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </body>
                </html>';
        }
    } else {
        display_message("Link Expired", "This password reset link is invalid or has expired.", true);
    }
    $stmt->close();
    $conn->close();
} else {
    display_message("Invalid Request", "No reset token was provided in the URL.", true);
}
