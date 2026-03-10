<?php
session_start();

// Check if either company_name or full_name is available
$user_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applicant Profile</title>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha384-oWrsaq8VDZLvTroj5fL2T92+EnfUq1Ed0xOY8BQKqkZIK7Wa+GQ94P7Lf0A/QKP5" crossorigin="anonymous"></script>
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
    <!-- Navigation Bar -->
    <!-- Search -->
    <?php
    include('config.php');
    include('navBar.php');
    $searchResults = ""; // Initialize search results variable

    if (isset($_GET['query']) || isset($_GET['filter1']) || isset($_GET['filter2'])) {
        $searchQuery = isset($_GET['query']) ? $conn->real_escape_string(htmlspecialchars($_GET['query'])) : "";
        $searchFilter1 = isset($_GET['location']) ? $conn->real_escape_string(htmlspecialchars($_GET['location'])) : "";
        $searchFilter2 = isset($_GET['job_type']) ? $conn->real_escape_string(htmlspecialchars($_GET['job_type'])) : "";

        // Start building the SQL query
        $sql = "SELECT * FROM jobs WHERE 1=1";

        // Append search query if provided
        if (!empty($searchQuery)) {
            $sql .= " AND job_title LIKE '%$searchQuery%'";
        }

        // Append filter1 (location) if provided
        if (!empty($searchFilter1)) {
            $sql .= " AND (location LIKE '$searchFilter1,%' OR location = '$searchFilter1')";
        }

        // Append filter2 (job type) if provided
        if (!empty($searchFilter2)) {
            $sql .= " AND job_type = '$searchFilter2'";
        }

        $result = $conn->query($sql);

        // Prepare the search results
        if ($result->num_rows > 0) {
            $searchResults .= "<div class='search-results-container'>";
            $searchResults .= "<div class='display row g-4 justify-content-center'>";
            while ($row = $result->fetch_assoc()) {
                $currentDate = date('Y-m-d');

                $searchResults .= "
                <div class='col'>
                    <div class='card shadow-sm'>
                        <div class='job-card'>
                            <div class='card-body'>
                                <div class='job-id' style='display:none;'>" . htmlspecialchars($row['id']) . "</div>
                                <div class='job-title'>" . htmlspecialchars($row['job_title']) . "</div>
                                <div class='company-location' name='company_name'>" . htmlspecialchars($row['company_name']) . "<br>" . htmlspecialchars($row['location']) . "</div>
                                <div class='job-description'>" . htmlspecialchars($row['job_description']) . "</div>
                                <div class='deadline'>Job-Type: <strong>" . htmlspecialchars($row['job_type']) . "</strong></div>
                                <div class='job-type'>Application Deadline: <strong>" . htmlspecialchars($row['deadline']) . "</strong></div>";

                if ($row['deadline'] >= $currentDate) {
                    $searchResults .= "<button class='btn apply-btn'onclick='window.location.href=\"apply_page.php?job_id=" . htmlspecialchars($row['id']) . "\"'>Apply Now</button>";
                } else {
                    $searchResults .= "<button class='btn apply-btn' disabled>Application Closed</button>";
                }

                $searchResults .= "
                            </div>
                        </div>
                    </div>
                </div>";
            }
            $searchResults .= "</div></div>";
        } else {
            $searchResults = "<div class='alert alert-warning mt-3'>No results found. Try adjusting your filters.</div>";
        }
    }
    // Fetch user profile data based on role
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
        $email = $_SESSION['email'];
        $userType = $_SESSION['user_type'] ?? null;

        if ($userType === 'jobseeker') {
            $sql = "SELECT * FROM jobseeker_profile WHERE email = ?";
        } elseif ($userType === 'employer') {
            $sql = "SELECT * FROM employer_profile WHERE email = ?";
        } else {
            echo "Invalid user type.";
            exit();
        }

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $profileData = $result->fetch_assoc();
        } else {
            echo "Profile data not found. Searched for email: $email";
            exit();
        }

        $stmt->close();
    }
    ?>


    <script>
        // Disable search button if no value is entered
        function validateSearch() {
            var query = document.getElementById("query").value.trim();
            var filter1 = document.getElementById("location").value;
            var filter2 = document.getElementById("job_type").value;

            // If no search query and filters are empty, disable the search button
            if (query === "" && filter1 === "" && filter2 === "") {
                document.getElementById("searchButton").disabled = true;
                setTimeout(function() {
                    document.getElementById("searchButton").disabled = false;
                }, 1000); // Re-enable the button after 1 second
                return false;
            }
            return true;
        }
        window.onload = function() {
            if (window.location.search) {
                // Remove query parameters from the URL
                history.replaceState(null, '', window.location.pathname);
            }
        };
    </script>








    <div class="container profile-container">
        <div class="row align-items-start">
            <div class="col-md-7">
                <h3 class="text-secondary" style="font-size: 2.75rem;">Profile</h3>
                <div class="basic-info-header mb-3">
                    <h5>BASIC INFO</h5>
                    <div class="btn-container">
                        <button type="button" class="btn btn-secondary" id="cancelBtn">Cancel</button>
                        <button type="button" class="btn btn-primary" id="saveBtn">Save</button>
                    </div>
                </div>
                <hr class="text-secondary">
                <form id="profileForm">

                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" value="<?= htmlspecialchars($profileData['full_name']) ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="title" class="form-label">Career Title</label>
                        <input type="text" class="form-control" id="title" value="<?= htmlspecialchars($profileData['title']) ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" value="<?= htmlspecialchars($profileData['email']) ?>" readonly>
                    </div>
                    <?php if ($userType === 'jobseeker'): ?>
                        <!-- Jobseeker Profile -->

                    <?php elseif ($userType === 'employer'): ?>
                        <!-- Employer Profile -->
                        <div class="mb-3">
                            <label for="company" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="company" value="<?= htmlspecialchars($profileData['company_name']) ?>" readonly>
                        </div>

                    <?php endif; ?>

                    <!-- <div class="col-md-6 mb-3">
                        <label class="form-label">NAME</label>
                        <input type="text" class="form-control" id="name" value="<?= htmlspecialchars($profileData['name'] ?? $profileData['full_name']) ?>" readonly>
                        <div class="error" id="nameError"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">TITLE</label>
                        <input type="text" class="form-control" id="title" value="<?= htmlspecialchars($profileData['title']) ?>" readonly>
                        <div class="error" id="titleError"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">EMAIL</label>
                        <input type="email" class="form-control" id="email" value="<?= htmlspecialchars($profileData['email']) ?>" readonly>
                        <div class="error" id="emailError"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ABOUT ME</label>
                        <hr class="text-secondary">
                        <textarea class="form-control" id="aboutMe" rows="3"></textarea>
                        <div class="error" id="aboutMeError"></div>
                    </div> -->
                </form>
            </div>
            <div class="vertical-line"></div>
            <div class="col-md-5 text-center position-relative">
                <button class="top-right-btn">change profile</button>
                <input type="file" id="profilePicInput" style="display: none;">

                <img id="profilePic" src="profile-icon-blue.png" class="profile-pic" alt="Profile Picture">

                <h4><?= htmlspecialchars($profileData['full_name'] ?? 'Name') ?></h4>
                <p class="mt-4"><?= htmlspecialchars($profileData['title'] ?? 'title') ?></p>
                <button class="btn btn-primary btn-sm mt-3" onclick="document.getElementById('profilePicInput').click();">
                    Change Profile Pic
                </button>

            </div>
        </div>
    </div>

    <script>
        document.getElementById("profilePicInput").addEventListener("change", function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById("profilePic").src = e.target.result;
                    document.getElementById("navbarProfilePic").src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>


    <!-- <div class="container text-center mt-5 mb-3">
        <button class="btn btn-success btn-lg">Start Test</button>
    </div> -->
    <script>
        document.getElementById("saveBtn").addEventListener("click", function() {
            let firstName = document.getElementById("firstName").value.trim();
            let lastName = document.getElementById("lastName").value.trim();
            let email = document.getElementById("email").value.trim();
            let title = document.getElementById("title").value.trim();
            let aboutMe = document.getElementById("aboutMe").value.trim();
            let valid = true;

            // مسح الأخطاء السابقة
            document.getElementById("firstNameError").innerText = "";
            document.getElementById("lastNameError").innerText = "";
            document.getElementById("emailError").innerText = "";
            document.getElementById("titleError").innerText = "";
            document.getElementById("aboutMeError").innerText = "";

            if (name === "") {
                document.getElementById("nameError").innerText = "Name is required";
                valid = false;
            }

            if (email === "" || !email.includes("@")) {
                document.getElementById("emailError").innerText = "Valid email is required";
                valid = false;
            }
            if (title === "") {
                document.getElementById("titleError").innerText = "Title is required";
                valid = false;
            }
            if (aboutMe === "") {
                document.getElementById("aboutMeError").innerText = "About Me section cannot be empty";
                valid = false;
            }

            if (valid) {
                alert("Profile saved successfully!");
            }
        });
    </script>

    <footer>
        <div class="container text-center">
            <div class="mt-3">
                <p>© 2025 JobPortal. All Rights Reserved.</p>
            </div>
        </div>
    </footer>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Initialize Quill editor
            const quill = new Quill("#jobDescriptionEditor", {
                theme: "snow"
            });

            // Select the hidden input
            const hiddenInput = document.getElementById("jobDescription");

            // Ensure hidden input exists
            if (!hiddenInput) {
                console.error("Hidden input jobDescription not found!");
                return;
            }

            // Update hidden input when Quill content changes
            quill.on("text-change", function() {
                hiddenInput.value = quill.getText().trim();

            });

            // Ensure value is set before form submission
            document.querySelector("form").addEventListener("submit", function(event) {
                hiddenInput.value = quill.getText().trim();

            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var employerModal = document.getElementById("employerModal");

            employerModal.addEventListener("show.bs.modal", function(event) {
                event.preventDefault(); // Stop modal from opening
                event.stopImmediatePropagation(); // Prevents further execution
                var loginAlert = new bootstrap.Modal(document.getElementById("loginAlertModal"));
                loginAlert.show();
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>