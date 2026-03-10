<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        /* --- Modern Modal Styles (Add to navBarStyle.css or <style> in user_modal.php) --- */

        /* General Modal Enhancements */
        .modal-content {
            border-radius: 0.75rem;
            /* Softer corners */
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            border: none;
        }

        .modal-header {
            background-color: #0056b3;
            /* Darker blue for header */
            color: #ffffff;
            border-bottom: none;
            border-radius: 0.75rem 0.75rem 0 0;
            padding: 1rem 1.5rem;
        }

        .modal-header .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
            /* Make close button white */
        }

        .modal-title {
            font-weight: 600;
            font-size: 1.25rem;
        }

        .modal-body {
            padding: 1.5rem 2rem 2rem 2rem;
            /* Adjust padding */
        }

        /* Form Enhancements */
        .form-label {
            font-weight: 500;
            color: #003d7a;
            /* Dark blue for labels */
            margin-bottom: 0.3rem;
        }

        .form-control {
            border-radius: 0.5rem;
            border: 1px solid #ced4da;
            padding: 0.75rem 1rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-control:focus {
            border-color: #007bff;
            /* Primary blue focus */
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
        }

        .form-text {
            font-size: 0.8rem;
            color: #5a7184;
        }

        /* Password Validation UI */
        .password-rules {
            list-style-type: none;
            padding-left: 0;
            font-size: 0.85em;
            margin-top: 5px;
            color: #6c757d;
            /* Muted text color for rules */
        }

        .password-rules li {
            margin-bottom: 3px;
            transition: color 0.3s ease;
        }

        .password-rules li.valid {
            color: #28a745;
            /* Green for valid rules */
        }

        .password-rules li.valid::before {
            content: '✓ ';
            font-weight: bold;
        }

        .password-rules li.invalid {
            color: #dc3545;
            /* Red for invalid rules */
        }

        .password-rules li.invalid::before {
            content: '✗ ';
            font-weight: bold;
        }

        /* Inline feedback for email */
        .validation-feedback {
            font-size: 0.85em;
            margin-top: 0.25rem;
        }

        .valid-feedback {
            color: #28a745;
            /* Green */
            display: none;
            /* Initially hidden */
        }

        .invalid-feedback {
            color: #dc3545;
            /* Red */
            display: none;
            /* Initially hidden */
        }

        /* Buttons */
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 0.6rem 1.2rem;
            font-weight: 500;
            border-radius: 0.5rem;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .btn-secondary {
            padding: 0.6rem 1.2rem;
            border-radius: 0.5rem;
            font-weight: 500;
        }

        /* Link styling within modal */
        #employerToggleLinks a,
        #toggleLinks a {
            /* Assuming #toggleLinks is for jobseeker */
            color: #007bff;
            font-weight: 500;
            text-decoration: none;
        }

        #employerToggleLinks a:hover,
        #toggleLinks a:hover {
            text-decoration: underline;
            color: #0056b3;
        }
    </style>
</head>

<body>

    <!-- Search -->
    <?php
    include('config.php');
    $searchResults = ""; // Initialize search results variable
    
    if (isset($_GET['query']) || isset($_GET['filter1']) || isset($_GET['filter2'])) {
        $searchQuery = isset($_GET['query']) ? $conn->real_escape_string(htmlspecialchars($_GET['query'])) : "";
        $searchFilter1 = isset($_GET['location']) ? $conn->real_escape_string(htmlspecialchars($_GET['location'])) : "";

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
                                <div class='company-location'>" . htmlspecialchars($row['location']) . "</div>
                                <div class='job-description'>" . htmlspecialchars($row['job_description']) . "</div>
                                <div class='job-type'>Job-Type: <strong>" . htmlspecialchars($row['job_type']) . "</strong></div>";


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
    ?>

    <!-- Jobseeker Modal -->
    <div class="modal fade" id="jobseekerModal" tabindex="-1" aria-labelledby="jobseekerModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="jobseekerModalLabel">Apply for a Job</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="apply.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="fullName" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="fullName" name="full_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email ID</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="resume" class="form-label">Upload Resume</label>
                            <input type="file" class="form-control" id="resume" name="resume" accept=".pdf,.doc,.docx"
                                required>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary" style="width:100px">Submit</button>
                            <button type="submit" class="btn btn-secondary" style="width:100px">Clear</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Employer Modal -->
    <div class="modal fade" id="employerModal" tabindex="-1" aria-labelledby="employerModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="employerModalLabel">Post a Job</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="post_job.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="jobTitle" class="form-label">Job Title (Max 100 characters)</label>
                            <input type="text" class="form-control" id="jobTitle" name="job_title" maxlength="100"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="companyNames" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="companyNames" name="company_name"
                                value="<?php echo htmlspecialchars($company_name); ?>" readonly required>
                        </div>
                        <div class="mb-3">
                            <label for="jobDescription" class="form-label">Job Description</label>
                            <div id="jobDescriptionEditor" class="form-control" style="height: 150px;"></div>
                            <input type="hidden" id="jobDescription" name="job_description">
                        </div>
                        <div class="mb-3">
                            <label for="jobskill" class="form-label">job Skill</label>
                            <input type="text" class="form-control" id="jobskill" name="job_skills" required>
                        </div>
                        <div class="mb-3">
                            <label for="jobType" class="form-label">Job Type</label>
                            <select class="form-control" id="jobType" name="job_type" required>
                                <option value="full_time">Full Time</option>
                                <option value="part_time">Part Time</option>
                                <option value="remote_working">Remote Working</option>
                                <option value="internship">Internship</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" class="form-control" id="location2" name="location" required>
                        </div>
                        <div class="mb-3">
                            <label for="salaryRange" class="form-label">Salary Range</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="salaryMin" name="salary_min"
                                    placeholder="Minimum" required>
                                <span class="input-group-text">-</span>
                                <input type="number" class="form-control" id="salaryMax" name="salary_max"
                                    placeholder="Maximum" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="applicationDeadline" class="form-label">Application Deadline</label>
                            <input type="date" class="form-control" id="applicationDeadline" name="application_deadline"
                                min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary" style="width:100px">Post Job</button>
                            <button type="reset" class="btn btn-secondary" style="width:100px">Clear</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Continue as Employer or Jobseeker Modal -->
    <div class="modal fade" id="continueModal" tabindex="-1" aria-labelledby="continueModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="continueModalLabel">Choose Your Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Do you want to continue as:</p>
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <!-- Employer Option -->
                        <div class="role-option" id="employerOption" style="cursor: pointer;" data-bs-toggle="modal"
                            data-bs-target="#employerRegistrationModal">
                            <i class="fas fa-briefcase fa-3x" style="color:rgb(62, 110, 181);"></i>
                            <h5 style="color:rgb(62, 110, 181);">Employer</h5>
                        </div>

                        <!-- OR Keyword -->
                        <div class="my-3">
                            <span class="text-muted" style="font-weight:700">OR</span>
                        </div>

                        <!-- Jobseeker Option -->
                        <div class="role-option" id="jobseekerOption" style="cursor: pointer;" data-bs-toggle="modal"
                            data-bs-target="#jobseekerRegistrationModal">
                            <i class="fas fa-user fa-3x" style="color:rgb(62, 110, 181);"></i>
                            <h5 style="color:rgb(62, 110, 181);">Jobseeker</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Employer Registration Form Modal -->
    <div class="modal fade" id="employerRegistrationModal" tabindex="-1"
        aria-labelledby="employerRegistrationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="employerRegistrationModalLabel">Employer Registration</h5>
                    <button type="button" class="btn-close" id="cancelButton" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Employer Registration Form -->
                    <div id="employerRegistrationForm">
                        <form action="employer_registration.php" method="POST" enctype="multipart/form-data"
                            id="empRegForm" onsubmit="return finalValidateEmployerForm()">
                            <div class="mb-3">
                                <label for="employerFullName" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="employerFullName" name="full_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="employerTitle" class="form-label">Your Title (e.g., CEO, HR Manager)</label>
                                <input type="text" class="form-control" id="employerTitle" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="companyName" class="form-label">Company Name</label>
                                <input type="text" class="form-control" id="companyName" name="company_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="employerAddress" class="form-label">Company Address</label>
                                <textarea class="form-control" name="company_address" id="employerAddress" rows="3"
                                    required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="aboutCompany" class="form-label">About Company</label>
                                <input type="text" class="form-control" id="aboutCompany" name="about_company">
                            </div>
                            <div class="mb-3">
                                <label for="employerEmail" class="form-label">Work Email ID</label>
                                <input type="email" class="form-control" id="employerEmail" name="email" required
                                    placeholder="username@yourcompany.com">
                                <small class="form-text">Email must be your official company email (e.g.,
                                    username@companyname.com).</small>
                                <div id="employerEmailFeedback" class="validation-feedback"></div>
                            </div>
                            <div class="mb-3">
                                <label for="employerPassword" class="form-label">Password</label>
                                <input type="password" class="form-control" id="employerPassword" name="password"
                                    required>
                                <ul class="password-rules mt-2" id="employerPasswordRules">
                                    <li id="empPassLength">Minimum 8 characters</li>
                                    <li id="empPassUpper">At least 1 uppercase letter</li>
                                    <li id="empPassLower">At least 1 lowercase letter</li>
                                    <li id="empPassNumber">At least 1 number</li>
                                    <li id="empPassSpecial">At least 1 special character (@$!%*?&)</li>
                                </ul>
                            </div>
                            <div class="mb-3">
                                <label for="employerConfirmPassword" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="employerConfirmPassword"
                                    name="confirm_password" required>
                                <div id="employerConfirmPasswordFeedback" class="validation-feedback"></div>
                            </div>
                            <div class="mb-3"> <label for="companyLogoEmpReg" class="form-label">Company Logo
                                    (Optional)</label>
                                <input type="file" class="form-control" id="companyLogoEmpReg" name="company_logo"
                                    accept="image/jpeg,image/png,image/gif">
                                <small class="form-text text-muted">Accepted formats: JPG, PNG, GIF. Max 2MB.</small>
                                <div id="employerLogoFeedback" class="validation-feedback"></div>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Register</button>
                                <button type="button" class="btn btn-secondary"
                                    onclick="clearEmployerForm()">Clear</button>
                            </div>
                        </form>
                    </div>

                    <!-- Employer Login Form -->
                    <div id="employerLoginForm" style="display:none;">
                        <?php
                        // Check if a login error exists for THIS specific modal
                        $is_emp_login_error = isset($_SESSION['login_error']) && isset($_GET['open_modal']) && $_GET['open_modal'] == 'employerRegistrationModal';
                        ?>
                        <form action="employer_login.php" method="POST">
                            <div class="mb-3">
                                <label for="employerLoginEmail" class="form-label">Email ID</label>
                                <input type="email"
                                    class="form-control <?php echo $is_emp_login_error ? 'is-invalid' : ''; ?>"
                                    id="employerLoginEmail" name="email" required
                                    placeholder="username@companyname.com">
                            </div>
                            <div class="mb-3">
                                <label for="employerLoginPassword" class="form-label">Password</label>
                                <input type="password"
                                    class="form-control <?php echo $is_emp_login_error ? 'is-invalid' : ''; ?>"
                                    id="employerLoginPassword" name="password" required>
                                <?php
                                if ($is_emp_login_error) {
                                    // Display the error message directly under the password field
                                    echo '<div class="invalid-feedback d-block">' . htmlspecialchars($_SESSION['login_error']) . '</div>';
                                    unset($_SESSION['login_error']); // Important: Clear the error after displaying it
                                }
                                ?>
                            </div>
                            <div class="text-end mb-3">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal"
                                    data-bs-dismiss="modal">Forgot Password?</a>
                            </div>
                            <button type="submit" class="btn btn-primary">Login</button>
                            <button type="button" class="btn btn-secondary"
                                onclick="clearEmployerLoginForm()">Clear</button>
                        </form>
                    </div>

                    <!-- Toggle Links -->
                    <div id="employerToggleLinks">
                        <p id="employerRegisterLink" style="display:none;"><a href="javascript:void(0)"
                                onclick="toggleEmployerForm('register')">Don't have an account? Register here</a></p>
                        <p id="employerLoginLink"><a href="javascript:void(0)"
                                onclick="toggleEmployerForm('login')">Already have an account? Login here</a></p>
                    </div>
                </div>

                <script>
                    function validateEmailFormat() {
                        const emailInput = document.getElementById('employerEmail');
                        const emailError = document.getElementById('emailError');
                        const companyName = document.getElementById('companyName').value.trim();

                        // Basic email format validation
                        const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

                        if (!emailRegex.test(emailInput.value)) {
                            emailError.textContent = 'Please enter a valid email in format username@companyname.com';
                            emailError.style.display = 'block';
                            emailInput.classList.add('is-invalid');
                            return false;
                        }

                        // Check if email domain matches company name
                        if (companyName) {
                            const expectedDomain = companyName.replace(/\s+/g, '').toLowerCase() + '.com';
                            const emailDomain = emailInput.value.split('@')[1].toLowerCase();

                            if (emailDomain !== expectedDomain) {
                                emailError.textContent = `Email domain should match your company name (e.g., username@${expectedDomain})`;
                                emailError.style.display = 'block';
                                emailInput.classList.add('is-invalid');
                                return false;
                            }
                        }

                        // If validation passes
                        emailError.style.display = 'none';
                        emailInput.classList.remove('is-invalid');
                        return true;
                    }

                    function validateEmail() {
                        return validateEmailFormat();
                    }

                    function clearEmployerForm() {
                        document.getElementById('employerRegistrationForm').reset();
                        document.getElementById('emailError').style.display = 'none';
                        document.getElementById('employerEmail').classList.remove('is-invalid');
                    }
                </script>

                <style>
                    .invalid-feedback {
                        color: #dc3545;
                        font-size: 0.875em;
                        margin-top: 0.25rem;
                    }

                    .is-invalid {
                        border-color: #dc3545 !important;
                    }
                </style>
            </div>
        </div>
    </div>

    <script>
        function toggleEmployerForm(formType) {
            if (formType === 'register') {
                document.getElementById('employerRegistrationForm').style.display = 'block';
                document.getElementById('employerLoginForm').style.display = 'none';
                document.getElementById('employerRegisterLink').style.display = 'none';
                document.getElementById('employerLoginLink').style.display = 'block';
            } else if (formType === 'login') {
                document.getElementById('employerRegistrationForm').style.display = 'none';
                document.getElementById('employerLoginForm').style.display = 'block';
                document.getElementById('employerRegisterLink').style.display = 'block';
                document.getElementById('employerLoginLink').style.display = 'none';
            }
        }

        function clearEmployerForm() {
            document.getElementById('companyLogo').value = '';
            document.getElementById('employerName').value = '';
            document.getElementById('employerTitle').value = '';
            document.getElementById('companyName').value = '';
            document.getElementById('employerAddress').value = '';
            document.getElementById('employerEmail').value = '';
            document.getElementById('employerPassword').value = '';
        }

        // Set initial state
        toggleEmployerForm('register');
    </script>


    <div class="modal fade" id="jobseekerRegistrationModal" tabindex="-1"
        aria-labelledby="jobseekerRegistrationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="jobseekerRegistrationModalLabel">Jobseeker Registration</h5>
                    <button type="button" class="btn-close" id="cancelButton" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Jobseeker Registration Form -->
                    <div id="registrationForm">
                        <form action="jobseeker_registration.php" method="POST" id="jsRegForm"
                            onsubmit="return finalValidateJobseekerForm()" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="jobseekerFullName" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="jobseekerFullName" name="full_name"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="jobseekerTitle" class="form-label">Your Desired Title / Current Role</label>
                                <input type="text" class="form-control" id="jobseekerTitle" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="jobseekerEmail" class="form-label">Email ID</label>
                                <input type="email" class="form-control" id="jobseekerEmail" name="email" required
                                    placeholder="username@gmail.com">
                                <small class="form-text">Please use your Gmail address (e.g.,
                                    username@gmail.com).</small>
                                <div id="jobseekerEmailFeedback" class="validation-feedback"></div>
                            </div>
                            <div class="mb-3">
                                <label for="jobseekerPassword" class="form-label">Password</label>
                                <input type="password" class="form-control" id="jobseekerPassword" name="password"
                                    required>
                                <ul class="password-rules mt-2" id="jobseekerPasswordRules">
                                    <li id="jsPassLength">Minimum 8 characters</li>
                                    <li id="jsPassUpper">At least 1 uppercase letter</li>
                                    <li id="jsPassLower">At least 1 lowercase letter</li>
                                    <li id="jsPassNumber">At least 1 number</li>
                                    <li id="jsPassSpecial">At least 1 special character (@$!%*?&)</li>
                                </ul>
                            </div>
                            <div class="mb-3">
                                <label for="jobseekerConfirmPassword" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="jobseekerConfirmPassword"
                                    name="confirm_password" required>
                                <div id="jobseekerConfirmPasswordFeedback" class="validation-feedback"></div>
                            </div>
                            <div class="mb-3">
                                <label for="jobseekerPhone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="jobseekerPhone" name="phone"
                                    pattern="^01[0-2,5]{1}[0-9]{8}$" maxlength="11" minlength="11"
                                    placeholder="e.g., 01012345678">
                            </div>
                            <div class="mb-3">
                                <label for="jobseekerAboutMe" class="form-label">About Me</label>
                                <input type="text" class="form-control" id="jobseekerAboutMe" name="about_me">
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Register</button>
                                <button type="button" class="btn btn-secondary"
                                    onclick="clearJobseekerRegForm()">Clear</button>
                            </div>
                        </form>
                    </div>

                    <!-- Jobseeker Login Form -->
                    <div id="loginForm" style="display:none;">
                        <?php
                        // Check if a login error exists for THIS specific modal
                        $is_js_login_error = isset($_SESSION['login_error']) && isset($_GET['open_modal']) && $_GET['open_modal'] == 'jobseekerRegistrationModal';
                        ?>
                        <form action="jobseeker_login.php" method="POST">
                            <div class="mb-3">
                                <label for="loginEmail" class="form-label">Email ID</label>
                                <input type="email"
                                    class="form-control <?php echo $is_js_login_error ? 'is-invalid' : ''; ?>"
                                    id="loginEmail" name="email" required placeholder="username@gmail.com">
                            </div>
                            <div class="mb-3">
                                <label for="loginPassword" class="form-label">Password</label>
                                <input type="password"
                                    class="form-control <?php echo $is_js_login_error ? 'is-invalid' : ''; ?>"
                                    id="loginPassword" name="password" required>
                                <?php
                                if ($is_js_login_error) {
                                    // Display the error message directly under the password field
                                    echo '<div class="invalid-feedback d-block">' . htmlspecialchars($_SESSION['login_error']) . '</div>';
                                    unset($_SESSION['login_error']); // Important: Clear the error after displaying it
                                }
                                ?>
                            </div>
                            <div class="text-end mb-3">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal"
                                    data-bs-dismiss="modal">Forgot Password?</a>
                            </div>
                            <button type="submit" class="btn btn-primary">Login</button>
                            <button type="button" class="btn btn-secondary"
                                onclick="clearJobseekerLoginForm()">Clear</button>
                        </form>
                    </div>
                    <!-- Toggle Links -->
                    <div id="toggleLinks">
                        <p id="registerLink" style="display:none;"><a href="javascript:void(0)"
                                onclick="toggleForm('register')">Don't have an account? Register here</a></p>
                        <p id="loginLink"><a href="javascript:void(0)" onclick="toggleForm('login')">Already have an
                                account? Login here</a></p>
                    </div>
                </div>

                <script>
                    function validateJobseekerEmailFormat() {
                        const emailInput = document.getElementById('jobseekerEmail');
                        const emailError = document.getElementById('jobseekerEmailError');
                        const emailValue = emailInput.value.trim();

                        const gmailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;

                        if (!gmailRegex.test(emailValue)) {
                            emailError.textContent = 'Please enter a valid Gmail address (username@gmail.com)';
                            emailError.style.display = 'block';
                            emailInput.classList.add('is-invalid');
                            return false;
                        }

                        emailError.style.display = 'none';
                        emailInput.classList.remove('is-invalid');
                        return true;
                    }

                    function validateJobseekerEmail() {
                        return validateJobseekerEmailFormat();
                    }

                    function clearJobseekerForm() {
                        document.getElementById('registrationForm').reset();
                        const emailInput = document.getElementById('jobseekerEmail');
                        const emailError = document.getElementById('jobseekerEmailError');
                        emailInput.classList.remove('is-invalid');
                        emailError.style.display = 'none';
                    }

                    function clearJobseekerLoginForm() {
                        document.getElementById('loginForm').reset();
                    }
                </script>

                <style>
                    .invalid-feedback {
                        color: #dc3545;
                        font-size: 0.875em;
                        margin-top: 0.25rem;
                    }

                    .is-invalid {
                        border-color: #dc3545 !important;
                    }
                </style>

            </div>
        </div>
    </div>
    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="forgotPasswordModalLabel">Forgot Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="forgot_password.php" method="POST">
                        <div class="mb-3">
                            <label for="forgotPasswordEmail" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="forgotPasswordEmail" name="email" required>
                            <div class="form-text">We'll send a password reset link to your email.</div>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Reset Link</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleForm(formType) {
            if (formType === 'register') {
                document.getElementById('registrationForm').style.display = 'block';
                document.getElementById('loginForm').style.display = 'none';
                document.getElementById('registerLink').style.display = 'none';
                document.getElementById('loginLink').style.display = 'block';
            } else if (formType === 'login') {
                document.getElementById('registrationForm').style.display = 'none';
                document.getElementById('loginForm').style.display = 'block';
                document.getElementById('registerLink').style.display = 'block';
                document.getElementById('loginLink').style.display = 'none';
            }
        }

        function clearForm() {
            document.getElementById('jobseekerName').value = '';
            document.getElementById('jobseekerEmail').value = '';
            document.getElementById('jobseekerPassword').value = '';
        }

        // Set initial state
        toggleForm('register');
    </script>


    <script>
        // Handle Employer and Jobseeker Modal Options
        document.getElementById('employerOption').addEventListener('click', function () {
            $('#continueModal').modal('hide'); // Close the initial modal
            $('#employerRegistrationModal').modal('show'); // Show the employer registration modal
        });

        document.getElementById('jobseekerOption').addEventListener('click', function () {
            $('#continueModal').modal('hide'); // Close the initial modal
            $('#jobseekerRegistrationModal').modal('show'); // Show the jobseeker registration modal
        });

        document.getElementById('cancelButton').addEventListener('click', function () {
            // Redirect to home page after closing the modal
            window.location.href = 'index.php';
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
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
            quill.on("text-change", function () {
                hiddenInput.value = quill.root.innerHTML.trim();

            });

            // Ensure value is set before form submission
            document.querySelector("form").addEventListener("submit", function (event) {
                hiddenInput.value = quill.root.innerHTML.trim();

            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var employerModal = document.getElementById("employerModal");

            employerModal.addEventListener("show.bs.modal", function (event) {
                <?php if (!$company_name): ?>
                    event.preventDefault(); // Stop modal from opening
                    event.stopImmediatePropagation(); // Prevents further execution
                    var loginAlert = new bootstrap.Modal(document.getElementById("loginAlertModal"));
                    loginAlert.show();
                <?php endif; ?>
            });
        });

        //latest employer immediate feedback
    </script>


    <script src="user_modal.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>