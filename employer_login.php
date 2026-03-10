<?php
session_start();

include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT id, full_name, title, company_name, email_id, password, logo FROM employer WHERE email_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    $login_success = false;
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Password is correct, prepare session data
            $_SESSION['loggedin'] = true;
            $_SESSION['user_type'] = 'employer';
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['company_name'] = $row['company_name'];
            $_SESSION['email'] = $row['email_id'];
            $_SESSION['logo'] = $row['logo'];
            $login_success = true;
        }
    }

    // --- FIX: Close resources here, before any exit() call ---
    $stmt->close();
    $conn->close();

    // --- Now, redirect based on the result ---
    if ($login_success) {
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['login_error'] = "Incorrect email or password. Please try again.";
        header("Location: index.php?open_modal=employerRegistrationModal&view=login&email_attempt=" . urlencode($email));
        exit();
    }
} else {
    // Redirect if accessed directly without POST
    header("Location: index.php");
    exit();
}