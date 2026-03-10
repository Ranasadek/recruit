<?php
include('config.php');
session_start();

// Get employer name from session or other identifier
$company_name = $_SESSION['company_name'] ?? '';

// Fetch employer profile data
$sql = "SELECT * FROM employer_profile WHERE company_name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $company_name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  $employerData = $result->fetch_assoc();
} else {
  echo "Employer profile not found.";
  exit();
}
$stmt->close();

// Fetch posted jobs for this employer (if you have a jobs table)
$jobs = [];
$jobs_sql = "SELECT job_title, job_type FROM jobs WHERE company_name = ?";
$jobs_stmt = $conn->prepare($jobs_sql);
$jobs_stmt->bind_param("s", $company_name);
$jobs_stmt->execute();
$jobs_result = $jobs_stmt->get_result();
while ($job = $jobs_result->fetch_assoc()) {
  $jobs[] = $job;
}
$jobs_stmt->close();

// Fetch location for the employer
$sql2 = "SELECT company_address FROM employer WHERE company_name = ?";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("s", $company_name);
$stmt2->execute();
$result2 = $stmt2->get_result();
if ($result2->num_rows > 0) {
  $row = $result2->fetch_assoc();
  $location = $row['company_address'] ?? '';
} else {
  $location = ''; // Default to empty if not found
}
$stmt2->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Employer Profile</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #edf2f7;
    }

    .header {
      background-color: #3266b5;
      color: white;
      padding: 20px 40px;
      text-align: center;
    }

    .profile-container {
      max-width: 800px;
      margin: 40px auto;
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
      padding: 30px;
    }

    .profile-header {
      display: flex;
      align-items: center;
      margin-bottom: 30px;
    }

    .logo {
      width: 90px;
      height: 90px;
      border-radius: 12px;
      background-color: #3266b5;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      color: white;
      margin-right: 20px;
      overflow: hidden;
    }

    .logo img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 12px;
    }

    .company-info h2 {
      margin: 0;
      font-size: 24px;
      color: #333;
    }

    .company-info p {
      margin: 5px 0;
      color: #666;
    }

    .profile-section {
      margin-top: 30px;
    }

    .profile-section h3 {
      margin-bottom: 10px;
      color: #3266b5;
      font-size: 20px;
    }

    .profile-section p,
    .profile-section li {
      color: #444;
      line-height: 1.6;
      font-size: 1.1rem;
    }

    ul {
      padding-left: 20px;
    }
  </style>
</head>

<body>
  <div class="header">
    <h1>Employer Profile</h1>
  </div>

  <div class="profile-container">
    <div class="profile-header">
      <div class="logo" id="logoDisplay">
        <?php
        if (!empty($employerData['logo_path'])) {
          echo '<img src="' . htmlspecialchars($employerData['logo_path']) . '" alt="Logo">';
        } else {
          echo '<span id="logoInitial">' . strtoupper(substr($employerData['company_name'], 0, 1)) . '</span>';
        }
        ?>
      </div>
      <div class="company-info">
        <h2 id="companyName"><?= htmlspecialchars($employerData['company_name']) ?></h2>
        <p id="companyTitle"><?= htmlspecialchars($employerData['industry'] ?? $employerData['company_title'] ?? '') ?></p>
        <p id="companyLocation"><?= htmlspecialchars($location) ?></p>
      </div>
    </div>

    <div class="profile-section">
      <h3>Contact Information</h3>
      <p>Email: <span id="companyEmail"><?= htmlspecialchars($employerData['email']) ?></span></p>
    </div>

    <div class="profile-section">
      <h3>About Company</h3>
      <p id="companyBio"><?= nl2br(htmlspecialchars($employerData['about_company'])) ?></p>
    </div>

    <div class="profile-section">
      <h3>Posted Jobs</h3>
      <ul id="postedJobsList">
        <?php if (count($jobs) > 0): ?>
          <?php foreach ($jobs as $job): ?>
            <li><strong><?= htmlspecialchars($job['job_title']) ?></strong> - <?= htmlspecialchars($job['job_type']) ?></li>
          <?php endforeach; ?>
        <?php else: ?>
          <li>No jobs posted yet.</li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</body>

</html>