<?php
session_start();

// Redirect if user is not logged in or not an jobseeker
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'jobseeker') {
    header("Location: signup.php");
    exit();
}

$full_name = $_SESSION['full_name'];
$email = $_SESSION['email'];
?>

<?php
include('config.php');

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data (matching table column names)
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);

    // Handle file upload
    $resume = $_FILES['resume'];
    $resume_name = $resume['name'];
    $resume_tmp_name = $resume['tmp_name'];
    $resume_error = $resume['error'];

    // Ensure the uploads directory exists
    $upload_directory = __DIR__ . "/Uploads/";
    if (!is_dir($upload_directory)) {
        mkdir($upload_directory, 0777, true);
    }

    // Check for file upload errors
    if ($resume_error === 0) {
        // Generate a unique name but keep the original filename
        $resume_ext = pathinfo($resume_name, PATHINFO_EXTENSION);
        $resume_new_name = uniqid('', true) . "_" . $resume_name;
        $resume_destination = $upload_directory . $resume_new_name;

        // Move the uploaded file to the uploads directory
        if (move_uploaded_file($resume_tmp_name, $resume_destination)) {
            // Prepare the SQL query to insert the data
            $sql = "INSERT INTO job_applications (full_name, email_id, resume) 
                    VALUES ('$full_name', '$email', '$resume_new_name')";

            // Execute the query
            if ($conn->query($sql) === TRUE) {
                header("Location:index.php");
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "There was an error uploading the resume.";
        }
    } else {
        echo "Error with the file upload.";
    }
}

// Close the database connection
$conn->close();
?>