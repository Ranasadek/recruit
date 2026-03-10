<?php
error_log("DEBUG config.php: Script starting. Included by: " . ($_SERVER['SCRIPT_FILENAME'] ?? 'unknown_script')); // Modified log

$h = 'localhost';
$u = 'root';
$p = ''; // Your database password
$db = 'jboard';

error_log("DEBUG config.php: Host, user, db_name are set. Attempting mysqli_connect for database '$db'.");

$conn = mysqli_connect($h, $u, $p, $db);

if (!$conn) {
    $connect_error_msg = mysqli_connect_error();
    error_log("DEBUG config.php: mysqli_connect FAILED. Error: " . $connect_error_msg);
    die("Database connection failed from config.php: " . $connect_error_msg);
} else {
    error_log("DEBUG config.php: mysqli_connect SUCCEEDED. \$conn is now set.");
}

error_log("DEBUG config.php: Script ending.");
