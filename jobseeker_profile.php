<?php
session_start();

// Check if either company_name or full_name is available
$user_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Jobseeker Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #e9f0fa 0%, #f8fafc 100%);
      min-height: 100vh;
    }

    .profile-main {
      max-width: 900px;
      margin: 40px auto;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 8px 32px rgba(50, 102, 181, 0.08);
      padding: 40px 32px 32px 32px;
    }

    .profile-header {
      display: flex;
      align-items: center;
      gap: 32px;
      margin-bottom: 32px;
      border-bottom: 1px solid #e3e8ee;
      padding-bottom: 24px;
    }

    .avatar {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background: #3266b5;
      color: #fff;
      font-size: 3.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(50, 102, 181, 0.10);
    }

    .avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 50%;
    }

    .profile-info {
      flex: 1;
    }

    .profile-info h1 {
      margin: 0 0 8px 0;
      font-size: 2.5rem;
      color: #234c90;
      font-weight: 700;
    }

    .profile-info h2 {
      margin: 0 0 8px 0;
      font-size: 1.5rem;
      color: #3266b5;
      font-weight: 500;
    }

    .profile-info p {
      margin: 0 0 4px 0;
      color: #666;
      font-size: 1.15rem;
    }

    .profile-section {
      margin-top: 32px;
      background: #f7faff;
      border-radius: 12px;
      padding: 24px 24px 16px 24px;
      box-shadow: 0 2px 8px rgba(50, 102, 181, 0.04);
    }

    .profile-section h3 {
      margin-top: 0;
      color: #3266b5;
      font-size: 1.4rem;
      margin-bottom: 16px;
      font-weight: 600;
    }

    .profile-section p,
    .profile-section li {
      font-size: 1.15rem;
      color: #444;
      margin-bottom: 8px;
    }

    #verifiedSkillsList li {
      font-size: 1.2rem;
      font-weight: 500;
      margin-bottom: 6px;
    }

    .edit-btn {
      background: #3266b5;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 12px 28px;
      font-size: 1.1rem;
      margin-top: 18px;
      cursor: pointer;
      transition: background 0.2s;
    }

    .edit-btn:hover {
      background: #234c90;
    }

    @media (max-width: 600px) {
      .profile-main {
        padding: 12px;
      }

      .profile-header {
        flex-direction: column;
        gap: 12px;
      }

      .avatar {
        width: 80px;
        height: 80px;
        font-size: 2rem;
      }

      .profile-info h1 {
        font-size: 1.5rem;
      }
    }
  </style>
  <!-- Include Quill script -->
  <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
  <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome for Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="navBarStyle.css">
</head>

<body>

  <?php
  include('config.php');
  include('navBar.php');
  $name = $_SESSION['full_name'] ?? '';
  // You can fetch user based on session, ID, or default
  $sql = "SELECT * FROM jobseeker_profile WHERE full_name = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $name);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($result->num_rows > 0) {
    $profileData = $result->fetch_assoc();
  } else {
    echo "Profile data not found. Searched for name: $name";
    exit();
  }

  $stmt->close();

  ?>


  <div class="profile-main">
    <div class="profile-header">
      <div class="avatar" id="avatarDisplay">
        <span id="avatarInitial"><?= strtoupper(substr($profileData['full_name'], 0, 1)) ?></span>
        <!-- If you have an avatar image, use <img src="..." alt="Avatar"> -->
      </div>
      <div class="profile-info">
        <h1><?= htmlspecialchars($profileData['full_name']) ?></h1>
        <h2><?= htmlspecialchars($profileData['title']) ?></h2>
      </div>
    </div>

    <div class="profile-section">
      <h3>Contact Information</h3>
      <p><b>Email:</b> <?= htmlspecialchars($profileData['email']) ?></p>
      <p><b>Phone:</b> <?= htmlspecialchars($profileData['phone']) ?></p>
    </div>

    <div class="profile-section">
      <h3>About Me</h3>
      <p><?= nl2br(htmlspecialchars($profileData['about_me'])) ?></p>
    </div>

    <div class="profile-section">
      <h3>Verified Skills</h3>
      <ul id="verifiedSkillsList">
        <?php
        $jobseeker = $_SESSION['full_name'];
        $skills_sql = "SELECT skill, final_score FROM verified_skills WHERE jobseeker = ? AND final_score >= 3";
        $skills_stmt = $conn->prepare($skills_sql);
        $skills_stmt->bind_param("s", $jobseeker);
        $skills_stmt->execute();
        $skills_result = $skills_stmt->get_result();
        if ($skills_result->num_rows > 0) {
          while ($row = $skills_result->fetch_assoc()) {
            echo "<li><b>" . htmlspecialchars($row['skill']) . "</b> <span style='color:#3266b5;'>(Score: " . intval($row['final_score']) . ")</span></li>";
          }
        } else {
          echo "<li>No verified skills yet.</li>";
        }
        $skills_stmt->close();
        ?>
      </ul>
      <button class="edit-btn" onclick="window.location.href='test.php'">Add New Skill</button>
    </div>

    <div class="profile-section">
      <h3>Jobs You Applied For</h3>
      <ul id="appliedJobsList">
        <?php
        // Query jobs the user applied for
        $applied_sql = "SELECT job_title, company_name, applied_date FROM applications WHERE applicant_name = ? ";
        $applied_stmt = $conn->prepare($applied_sql);
        $applied_stmt->bind_param("s", $jobseeker);
        $applied_stmt->execute();
        $applied_result = $applied_stmt->get_result();
        if ($applied_result->num_rows > 0) {
          while ($job = $applied_result->fetch_assoc()) {
            echo "<li><strong>" . htmlspecialchars($job['job_title']) . "</strong> at " . htmlspecialchars($job['company_name']) . " - " . htmlspecialchars($job['applied_date']) . "</li>";
          }
        } else {
          echo "<li>You have not applied for any jobs yet.</li>";
        }
        $applied_stmt->close();
        ?>
      </ul>
    </div>
  </div>
  <!-- Font Awesome for icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <script>
    function addSkill() {
      const skill = prompt("Enter new skill you've passed:");
      if (skill) {
        const li = document.createElement("li");
        li.innerHTML = "<b>" + skill + "</b>";
        document.getElementById("verifiedSkillsList").appendChild(li);
      }
    }
  </script>

</body>

</html>