<?php
session_start();

// Redirect if user is not logged in or not an employer
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'employer') {
    header("Location: index.php"); // Changed from signup.php to index.php for a general redirect
    exit();
}

// Ensure company_name is in session if other parts of your application rely on it,
// but for the SQL insert, we'll use the company_name from the submitted form.
// $user_name = $_SESSION['company_name']; // This variable was in the original but not used in the INSERT logic
// $company_name_session = $_SESSION['company_name']; // This was in the original

include('config.php');

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $job_title = $conn->real_escape_string($_POST['job_title']);
    $company_name_from_form = $conn->real_escape_string($_POST['company_name']); // Data from form
    $job_description = $conn->real_escape_string($_POST['job_description']); // For text from Quill, consider using prepared statements for better security against XSS if storing HTML.
    $job_type = $conn->real_escape_string($_POST['job_type']);
    $job_skills = $conn->real_escape_string($_POST['job_skills']); // This was in the original but not used in the INSERT logic
    $location = $conn->real_escape_string($_POST['location']);
    $salary_min = $conn->real_escape_string($_POST['salary_min']);
    $salary_max = $conn->real_escape_string($_POST['salary_max']);
    $application_deadline = $conn->real_escape_string($_POST['application_deadline']);

    // --- Entire logo handling section removed ---
    // No $upload_dir, no $_FILES['company_logo'] processing, no $target_file

    // Insert data into the database (logo column and its value are removed)
    // IMPORTANT: It's highly recommended to switch to prepared statements here for security.
    // For simplicity as requested, I'm modifying the original direct query structure.
    $sql = "INSERT INTO jobs (job_title, company_name, job_description, job_type, job_skills, location, min_salary, max_salary, deadline)
            VALUES (
                '$job_title',
                '$company_name_from_form',
                '$job_description',
                '$job_type',
                '$job_skills',
                '$location',
                 " . ($salary_min !== '' ? "'$salary_min'" : "NULL") . ", 
                 " . ($salary_max !== '' ? "'$salary_max'" : "NULL") . ",
                '$application_deadline'
            )";
    // Note on salaries: if they can be empty and your DB column for salary is numeric and allows NULL,
    // you should insert NULL. Otherwise, ensure they are valid numbers or 0.
    // The above handles empty strings by inserting NULL, assuming salary columns allow NULL.
    // If salary columns are NOT NULL, you must provide a default (e.g., 0) or ensure they are always submitted.

    if ($conn->query($sql) === TRUE) {
        header("Location:index.php");
        exit(); // Good practice to exit after a header redirect
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
