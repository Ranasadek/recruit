<?php
// Start session
session_start();

if (isset($_SESSION['registration_error']) && !empty($_SESSION['registration_error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert" style="position: fixed; top: 70px; left: 50%; transform: translateX(-50%); z-index: 1070; min-width: 300px; text-align: center; padding: 1rem 3.5rem 1rem 1.5rem;">';
    echo '<strong>Error:</strong> ' . htmlspecialchars($_SESSION['registration_error']);
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo '</div>';
    unset($_SESSION['registration_error']);
}

// Check if either company_name or full_name is available
$user_name = isset($_SESSION['company_name']) ? $_SESSION['company_name'] : (isset($_SESSION['full_name']) ? $_SESSION['full_name'] : null);
$company_name = isset($_SESSION['company_name']) ? $_SESSION['company_name'] : null;
$userType = $_SESSION['user_type'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recruit</title>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"
        integrity="sha384-oWrsaq8VDZLvTroj5fL2T92+EnfUq1Ed0xOY8BQKqkZIK7Wa+GQ94P7Lf0A/QKP5"
        crossorigin="anonymous"></script>
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="navBarStyle.css">
    <style>
        /* === Revamped Employer Card Styles === */
        /* Place in <head><style> of index.php or at the end of navBarStyle.css */

        .employer-action-card {
            border: none;
            /* Override default card border if any */
            border-radius: 0.75rem;
            /* Slightly softer radius */
            background-color: #ffffff;
            transition: transform 0.25s ease-in-out, box-shadow 0.25s ease-in-out;
            border-top: 4px solid #007bff;
            /* Primary blue accent on top */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08) !important;
            /* Default shadow, using !important to ensure it applies if other shadows are too strong */
            margin-top: 1.5rem;
            /* Space above the card */
            margin-bottom: 1.5rem;
            /* Space below the card */
        }

        .employer-action-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0, 77, 153, 0.12) !important;
            /* Enhanced hover shadow */
        }

        .employer-icon-wrapper {
            background-color: rgba(0, 123, 255, 0.1);
            /* Lighter, translucent blue */
            color: #007bff;
            /* Icon color */
            width: 75px;
            /* Adjusted size */
            height: 75px;
            border-radius: 50%;
            display: inline-flex;
            /* Use inline-flex for easier centering if needed */
            align-items: center;
            justify-content: center;
            /* margin-left: auto; remove if text-center on parent is enough */
            /* margin-right: auto; remove if text-center on parent is enough */
        }

        .employer-action-card .card-title.display-6 {
            color: #003d7a;
            /* Darker, more saturated blue for the title */
            font-weight: 600;
            font-size: 1.8rem;
            /* Adjusted title size */
        }

        .employer-action-card .card-text.lead {
            color: #5a6268;
            /* Standard muted text color */
            font-size: 1.1rem;
            /* Readable size for paragraph */
            line-height: 1.6;
        }

        /* Styling for the specific "Create Job Posting" button */
        .btn-post-job {
            background-color: #007bff;
            /* Solid primary blue */
            border-color: #007bff;
            color: white;
            font-weight: 500;
            border-radius: 30px;
            /* Pill shape */
            transition: background-color 0.2s ease-in-out, border-color 0.2s ease-in-out, transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.2);
            /* padding: 12px 30px; already on button via Bootstrap btn-lg and px-5 py-3 */
        }

        .btn-post-job .fas {
            /* Icon styling within the button */
            margin-right: 8px;
            transition: transform 0.2s ease-in-out;
        }

        .btn-post-job:hover {
            background-color: #0056b3;
            /* Darker blue on hover */
            border-color: #0056b3;
            color: white;
            /* Ensure text remains white */
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(0, 91, 179, 0.25);
        }

        .btn-post-job:active {
            transform: translateY(0);
            box-shadow: 0 2px 5px rgba(0, 91, 179, 0.2);
        }

        /* Adjustments if this card is the main focus for logged-in employers */
        .action-cards-section .row.justify-content-center .col-sm-12.col-md-8.col-lg-7.mx-auto {
            /* This targets the column holding the revamped card specifically if needed */
            /* For example, to ensure it's the only card taking up more space if other cards are present */
        }

        /* === Revamped Job Seeker Card Styles === */
        .jobseeker-action-card {
            border: none;
            border-radius: 1rem;
            background-color: #ffffff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 5px solid #28a745;
            /* Green accent for job seeker */
            margin-top: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08) !important;
        }

        .jobseeker-action-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(40, 167, 69, 0.18) !important;
            /* Greenish shadow */
        }

        .jobseeker-icon-wrapper {
            background-color: #eaf6ec;
            /* Light green */
            color: #28a745;
            /* Success green for icon */
            width: 90px;
            height: 90px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            margin-right: auto;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.15);
        }

        .jobseeker-action-card .card-title.display-6 {
            color: #1c7430;
            /* Darker green for title */
            font-weight: 600;
        }

        .jobseeker-action-card .card-text.lead {
            color: #495057;
            font-size: 1.15rem;
            line-height: 1.65;
            max-width: 90%;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-test-skills {
            background-image: linear-gradient(to right, #28a745 0%, #218838 70%, #1e7e34 100%);
            /* Green gradient */
            color: white;
            border: none;
            font-size: 1.2rem;
            font-weight: 500;
            border-radius: 50px;
            transition: all 0.35s ease;
            box-shadow: 0 7px 14px rgba(40, 167, 69, 0.25);
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .btn-test-skills .fas {
            margin-right: 10px;
            font-size: 1.1em;
            transition: transform 0.3s ease;
        }

        .btn-test-skills:hover {
            background-image: linear-gradient(to right, #218838 0%, #1e7e34 70%, #28a745 100%);
            color: white;
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 12px 22px rgba(33, 136, 56, 0.3);
        }

        .btn-test-skills:active {
            transform: translateY(-1px);
            box-shadow: 0 5px 10px rgba(33, 136, 56, 0.2);
        }

        /* === Generic Welcome Card Styles === */
        .generic-welcome-card {
            border: none;
            border-radius: 1rem;
            background-color: #ffffff;
            margin-top: 20px;
            margin-bottom: 20px;
            border-top: 5px solid #6c757d;
            /* Neutral grey accent */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07) !important;
        }

        .guest-icon-wrapper {
            background-color: #f0f0f0;
            color: #6c757d;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            margin-right: auto;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .generic-welcome-card .card-title {
            color: #343a40;
            font-weight: 600;
        }

        .generic-welcome-card .btn-primary.btn-action {
            background-color: #007bff;
            border-color: #007bff;
        }

        .generic-welcome-card .btn-primary.btn-action:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .btn-action {
            border-radius: 50px;
            font-weight: 500;
        }

        /* === Enhanced Job Search Results Styles === */
        .search-results-display .job-listing-card {
            border-radius: .75rem;
            border: 1px solid #e9ecef;
            background-color: #fff;
            transition: all 0.3s ease-in-out;
            /* Make the card itself clickable */
            cursor: pointer;
            position: relative;
            /* Needed for absolute positioning of 'Read More' */
            padding-bottom: 60px;
            /* Make space for the 'Read More' button */
        }

        .search-results-display .job-listing-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .7rem 1.2rem rgba(0, 0, 0, .1) !important;
            /* Softer hover shadow */
        }

        .search-results-display .job-listing-card .card-title {
            color: #0056b3;
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .search-results-display .job-listing-card .company-name {
            font-size: 0.95rem;
            color: #5a6268;
            margin-bottom: 0.5rem;
        }

        .search-results-display .job-listing-card .job-description-preview {
            font-size: 0.9rem;
            color: #6c757d;
            min-height: 60px;
            /* Approx 3-4 lines */
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            /* Show 3 lines */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 0.5rem;
            /* Reduced margin to make space for 'Read More' link */
        }

        .search-results-display .job-listing-card .job-meta {
            font-size: 0.85rem;
            /* Remove padding from bottom here, it's now controlled by .card padding-bottom */
            padding-bottom: 0 !important;
        }

        .search-results-display .job-listing-card .job-type-badge {
            background-color: #e7f3fe;
            color: #0056b3;
            padding: .3em .65em;
            font-weight: 500;
            font-size: 0.8rem;
            border-radius: .25rem;
        }

        /* MODIFIED: Apply button styling within the card, not the modal button */
        .search-results-display .job-listing-card .btn-apply-now {
            background-color: #28a745;
            border-color: #28a745;
            color: white;
            font-weight: 500;
            width: auto;
            /* Allow button to size naturally */
            padding: 0.4rem 0.8rem;
            /* Keep existing padding */
            font-size: 0.9rem;
            /* Keep existing font size */
            position: absolute;
            bottom: 15px;
            left: 15px;
            /* Aligned to the left, inside card */
        }


        .search-results-display .job-listing-card .btn-apply-now:hover {
            background-color: #218838;
            border-color: #1e7e34;
            color: white;
        }

        .search-results-display .job-listing-card.job-expired {
            background-color: #f8f9fa;
            opacity: 0.75;
            cursor: default;
        }

        .search-results-display .job-listing-card.job-expired .card-title,
        .search-results-display .job-listing-card.job-expired .btn-apply-now {
            pointer-events: none;
        }

        /* Styles for the new "Read More" link */
        .read-more-link {
            font-size: 0.85rem;
            color: #007bff;
            /* Bootstrap primary blue */
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
            margin-top: 5px;
            /* Space above the link */
            display: inline-block;
            /* Allows margin-top and proper alignment */
            position: absolute;
            /* Position relative to the card */
            bottom: 60px;
            /* Below description, above apply button */
            left: 15px;
            /* Align with card content */
        }

        .read-more-link:hover {
            text-decoration: underline;
        }


        /* Styles for Job Details Modal */
        #jobDetailsModal .modal-header {
            background-color: #007bff;
            color: white;
        }

        #jobDetailsModal .modal-title {
            font-weight: bold;
        }

        #jobDetailsModal .modal-body strong {
            color: #0056b3;
        }

        /* IMPORTANT FIX: Style for the modal's apply button */
        #jobDetailsModal #modalApplyBtn {
            /* Target the button specifically within the modal */
            background-color: #28a745;
            /* Green color for consistency */
            border-color: #28a745;
            /* Keep original button size/padding */
            width: auto;
            /* Ensure it's not 100% wide */
            padding: 0.75rem 1.5rem;
            /* Standard Bootstrap button padding, adjust if different original size */
            font-size: 1rem;
            /* Standard Bootstrap button font size, adjust if different original size */
        }

        #jobDetailsModal #modalApplyBtn:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
    </style>
</head>

<body>

    <?php
    include('config.php');
    include('navBar.php');
    include('user_modal.php');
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
        if ($result && $result->num_rows > 0) {
            $searchResults .= "<div class='search-results-display container mt-4'>";
            $searchResults .= "<h3 class='mb-4 text-center text-secondary'>Search Results</h3>";
            $searchResults .= "<div class='row g-4 justify-content-start'>";
            while ($row = $result->fetch_assoc()) {
                $is_expired = (new DateTime($row['deadline']) < new DateTime('today'));
                $job_card_class = $is_expired ? 'job-expired' : '';

                // --- MODIFIED: Truncate and prepare description ---
                // Get the full description (might contain HTML from Quill.js)
                $full_description_html = $row['job_description'];
                // Strip HTML tags for truncation preview
                $plain_text_description = strip_tags($full_description_html);
                $truncated_description = substr($plain_text_description, 0, 150); // Adjust length as needed
                $needs_read_more = (strlen($plain_text_description) > 150);
                if ($needs_read_more) {
                    $truncated_description .= '...';
                }
                // --- END MODIFIED ---
    
                $job_id = htmlspecialchars($row['id']);
                $job_title = htmlspecialchars($row['job_title']);
                $company_name_display = htmlspecialchars($row['company_name']);
                $location = htmlspecialchars($row['location']);
                $job_type = htmlspecialchars(ucwords(str_replace('_', ' ', $row['job_type'])));
                $deadline_formatted = date("M j, Y", strtotime($row['deadline']));

                $searchResults .= "
                <div class='col-md-6 col-lg-4 d-flex align-items-stretch'>
                    <div class='card job-listing-card {$job_card_class} shadow-sm w-100 h-100'
                         data-bs-toggle='modal' data-bs-target='#jobDetailsModal'
                         data-job-id='{$job_id}'
                         data-job-title='{$job_title}'
                         data-company-name='{$company_name_display}'
                         data-location='{$location}'
                         data-job-description='" . htmlspecialchars($full_description_html) . "' " // Pass full HTML description
                    . "data-job-type='{$job_type}'
                         data-deadline='{$deadline_formatted}'
                         data-is-expired='{$is_expired}'>
                        <div class='card-body d-flex flex-column'>
                            <h5 class='card-title'>" . $job_title . "</h5>
                            <h6 class='card-subtitle mb-2 text-muted company-name'>" . $company_name_display . "</h6>
                            <p class='card-text mb-1 text-muted small'><i class='fas fa-map-marker-alt me-2 text-secondary'></i>" . $location . "</p>
                            <p class='card-text job-description-preview flex-grow-1'>" . nl2br(htmlspecialchars($truncated_description)) . "</p>
                            ";
                if ($needs_read_more) {
                    $searchResults .= "<a href='#' class='read-more-link' data-bs-toggle='modal' data-bs-target='#jobDetailsModal'
                                    data-job-id='{$job_id}'
                                    data-job-title='{$job_title}'
                                    data-company-name='{$company_name_display}'
                                    data-location='{$location}'
                                    data-job-description='" . htmlspecialchars($full_description_html) . "'
                                    data-job-type='{$job_type}'
                                    data-deadline='{$deadline_formatted}'
                                    data-is-expired='{$is_expired}' onclick='event.stopPropagation();'>Read More</a>";
                }

                $searchResults .= "
                            <div class='job-meta mt-auto pt-3 border-top'>
                                <span class='badge job-type-badge me-2'>" . $job_type . "</span>
                                <p class='card-text mb-2 mt-1'><small class='text-danger fw-bold'>Deadline: " . $deadline_formatted . "</small></p>
                                <a href='#' class='btn btn-apply-now'
                                    data-job-id='{$job_id}'
                                    data-job-title='{$job_title}'
                                    data-company-name='{$company_name_display}'
                                    data-is-expired='{$is_expired}'>
                                    Apply Now <i class='fas fa-arrow-right ms-1'></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>";
            }
            $searchResults .= "</div></div>";
        } else {
            if (
                (isset($_GET['query']) && !empty(trim($_GET['query']))) ||
                (isset($_GET['location']) && !empty(trim($_GET['location']))) ||
                (isset($_GET['job_type']) && !empty(trim($_GET['job_type'])))
            ) {
                $searchResults = "<div class='container mt-4'><div class='alert alert-warning text-center'>No job listings found matching your search criteria.</div></div>";
            }
        }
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
                setTimeout(function () {
                    document.getElementById("searchButton").disabled = false;
                }, 1000); // Re-enable the button after 1 second
                return false;
            }
            return true;
        }
        window.onload = function () {
            if (window.location.search) {
                // Remove query parameters from the URL
                history.replaceState(null, '', window.location.pathname);
            }
        };
    </script>
    <section class="hero-section">
        <div class="container">
            <div class="text-center mb-4">
                <h1 class="display-5">Find Your Dream Job</h1>
                <p class="lead">Search for jobs by location and type</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <form action="" method="GET" onsubmit="return validateSearch();">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="query" id="query"
                                placeholder="Search for jobs" aria-label="Search for jobs" required>
                            <button class="btn btn-primary" type="submit" id="searchButton">Search</button>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <select class="form-select" name="location" id="location1">
                                    <option value="">Select Location</option>
                                    <option value="Egypt" <?php echo (isset($_GET['filter1']) && $_GET['filter1'] == 'Egypt') ? 'selected' : ''; ?>>Egypt</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <select class="form-select" name="job_type" id="job_type">
                                    <option value="">Select Job Type</option>
                                    <option value="full time" <?php echo (isset($_GET['filter2']) && $_GET['filter2'] == 'Full Time') ? 'selected' : ''; ?>>Full time</option>
                                    <option value="part time" <?php echo (isset($_GET['filter2']) && $_GET['filter2'] == 'Part Time') ? 'selected' : ''; ?>>Part Time</option>
                                    <option value="remote working" <?php echo (isset($_GET['filter2']) && $_GET['filter2'] == 'Remote Working') ? 'selected' : ''; ?>>Remote Working
                                    </option>
                                    <option value="internship" <?php echo (isset($_GET['filter2']) && $_GET['filter2'] == 'Internship') ? 'selected' : ''; ?>>Internship</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <div class="container mt-4" id="search-results-area">
        <?php
        if (!empty($searchResults)) {
            echo $searchResults;
        } else if (!isset($_GET['query']) && !isset($_GET['location']) && !isset($_GET['job_type'])) {
            echo "<div class='alert alert-info mt-3 text-center'>Use the search bar above to find job opportunities.</div>";
        }
        ?>
    </div>

    <div class="modal fade" id="jobDetailsModal" tabindex="-1" aria-labelledby="jobDetailsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="jobDetailsModalLabel">Job Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h4 id="modalJobTitle"></h4>
                    <p class="text-muted"><strong id="modalCompanyName"></strong> - <span id="modalLocation"></span></p>
                    <hr>
                    <p><strong>Job Type:</strong> <span id="modalJobType"></span></p>
                    <p><strong>Application Deadline:</strong> <span id="modalDeadline"></span></p>
                    <p><strong>Description:</strong></p>
                    <div id="modalJobDescription"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="#" id="modalApplyBtn" class="btn btn-primary apply-btn">Apply Now</a>
                </div>
            </div>
        </div>
    </div>


    <section class="py-5">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <?php if (empty($userType)): ?>
                    <div class="col-sm-12 col-md-8 col-lg-7 mx-auto">
                        <div class="card generic-welcome-card text-center shadow-sm p-md-4">
                            <div class="card-body">
                                <div class="guest-icon-wrapper mb-4">
                                    <i class="fas fa-door-open fa-3x"></i>
                                </div>
                                <h5 class="card-title h2 mb-3">Welcome to Recruit!</h5>
                                <p class="card-text lead mb-4">
                                    Your gateway to connecting talent with opportunity. Log in or register to find jobs or
                                    post openings.
                                </p>
                                <button class="btn btn-primary btn-lg btn-action px-5 py-3" data-bs-toggle="modal"
                                    data-bs-target="#continueModal">
                                    Login / Sign Up
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($userType === 'jobseeker'): ?>
                    <div class="col-sm-12 col-md-8 col-lg-7 mx-auto">
                        <div class="card jobseeker-action-card shadow-lg">
                            <div class="card-body p-4 p-md-5 text-center">
                                <div class="jobseeker-icon-wrapper mb-4">
                                    <i class="fas fa-user-graduate fa-3x"></i>
                                </div>
                                <h5 class="card-title display-6 mb-3">Sharpen Your Skills</h5>
                                <p class="card-text lead mb-4 px-md-3">
                                    Discover opportunities, test your abilities with AI-powered assessments, and take the
                                    next leap in your career.
                                </p>
                                <a href="test.php" class="btn btn-lg btn-test-skills px-5 py-3">
                                    <i class="fas fa-vial me-2"></i>Take a Skills Test
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($userType === 'employer'): ?>
                    <div class="col-sm-12 col-md-8 col-lg-7 mx-auto">
                        <div class="card employer-action-card shadow-lg">
                            <div class="card-body p-4 p-md-5 text-center">
                                <div class="employer-icon-wrapper mb-4">
                                    <i class="fas fa-bullhorn fa-3x"></i>
                                </div>
                                <h5 class="card-title display-6 mb-3">Post a New Job</h5>
                                <p class="card-text lead mb-4 px-md-3">
                                    Attract top talent by sharing your job opportunity with our skilled community.
                                    It's quick and easy to get started.
                                </p>
                                <button class="btn btn-lg btn-post-job px-5 py-3" data-bs-toggle="modal"
                                    data-bs-target="#employerModal">
                                    <i class="fas fa-plus-circle me-2"></i>Create Job Posting
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
    </section>


    <div class="modal fade" id="loginAlertModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Access Denied</h5>
                    <button type="button" id="cancelButton" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Please login or register as a employer to post a job.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="cancelButton" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>



    <footer>
        <div class="container text-center">
            <div class="mt-3">
                <p>&copy; 2025 Recruit. All Rights Reserved.</p>
            </div>
        </div>
    </footer>
    <script src="notifications.js"></script>

    <script>
        // JavaScript to populate the Job Details Modal when a job card is clicked
        document.addEventListener('DOMContentLoaded', function () {
            var jobDetailsModal = document.getElementById('jobDetailsModal');
            jobDetailsModal.addEventListener('show.bs.modal', function (event) {
                // Button or card that triggered the modal
                var triggerElement = event.relatedTarget;

                // Extract info from data-* attributes
                var jobId = triggerElement.getAttribute('data-job-id');
                var jobTitle = triggerElement.getAttribute('data-job-title');
                var companyName = triggerElement.getAttribute('data-company-name');
                var location = triggerElement.getAttribute('data-location');
                var jobDescription = triggerElement.getAttribute('data-job-description');
                var jobType = triggerElement.getAttribute('data-job-type');
                var deadline = triggerElement.getAttribute('data-deadline');
                var isExpired = triggerElement.getAttribute('data-is-expired') === 'true';

                // Update the modal's content
                var modalJobTitle = jobDetailsModal.querySelector('#modalJobTitle');
                var modalCompanyName = jobDetailsModal.querySelector('#modalCompanyName');
                var modalLocation = jobDetailsModal.querySelector('#modalLocation');
                var modalJobType = jobDetailsModal.querySelector('#modalJobType');
                var modalDeadline = jobDetailsModal.querySelector('#modalDeadline');
                var modalJobDescription = jobDetailsModal.querySelector('#modalJobDescription');
                var modalApplyBtn = jobDetailsModal.querySelector('#modalApplyBtn');

                modalJobTitle.textContent = jobTitle;
                modalCompanyName.textContent = companyName;
                modalLocation.textContent = location;
                modalJobType.textContent = jobType;
                modalDeadline.textContent = deadline;
                modalJobDescription.innerHTML = jobDescription; // Set innerHTML to render HTML content

                if (isExpired) {
                    modalApplyBtn.classList.add('disabled');
                    modalApplyBtn.textContent = 'Application Closed';
                    modalApplyBtn.removeAttribute('href'); // Ensure no link is active
                    modalApplyBtn.setAttribute('title', 'This job application is closed.');
                    // Also ensure it doesn't try to open other modals
                    modalApplyBtn.removeAttribute('data-bs-toggle');
                    modalApplyBtn.removeAttribute('data-bs-target');
                    modalApplyBtn.onclick = null;
                } else {
                    modalApplyBtn.classList.remove('disabled');
                    modalApplyBtn.textContent = 'Apply Now';
                    // Determine where to link the apply button
                    var userType = "<?php echo $userType; ?>";

                    if (userType === 'jobseeker') {
                        modalApplyBtn.setAttribute('href', 'apply_page.php?job_id=' + jobId);
                        modalApplyBtn.onclick = null; // Clear any previous onclick
                        modalApplyBtn.removeAttribute('data-bs-toggle'); // Remove modal toggle attributes
                        modalApplyBtn.removeAttribute('data-bs-target');
                    } else if (userType === 'employer') {
                        modalApplyBtn.classList.add('disabled');
                        modalApplyBtn.textContent = 'Apply Now';
                        modalApplyBtn.removeAttribute('href');
                        modalApplyBtn.setAttribute('title', 'Employers cannot apply for jobs.');
                        modalApplyBtn.onclick = null; // Ensure no action on click
                        modalApplyBtn.removeAttribute('data-bs-toggle');
                        modalApplyBtn.removeAttribute('data-bs-target');
                    } else {
                        // Guest user: open login modal
                        modalApplyBtn.classList.remove('disabled');
                        modalApplyBtn.textContent = 'Login to Apply';
                        modalApplyBtn.removeAttribute('href'); // No direct link, modal will open
                        modalApplyBtn.setAttribute('title', 'Please login or register as a jobseeker to apply.');
                        modalApplyBtn.setAttribute('data-bs-toggle', 'modal');
                        modalApplyBtn.setAttribute('data-bs-target', '#jobseekerRegistrationModal');
                        // Add an onclick to hide the current modal before opening the login modal
                        modalApplyBtn.onclick = function () {
                            var myModalEl = document.getElementById('jobDetailsModal');
                            var modal = bootstrap.Modal.getInstance(myModalEl);
                            modal.hide();
                        };
                    }
                }
            });
        });

        // Add event listener to the static "Apply Now" buttons on job cards in search results
        document.addEventListener('click', function (event) {
            // Check if the clicked element (or its closest parent) is a .btn-apply-now
            let targetButton = event.target.closest('.btn-apply-now');

            if (targetButton && !targetButton.classList.contains('disabled')) { // Ensure it's the apply button and not disabled
                var jobId = targetButton.getAttribute('data-job-id');
                var isExpired = targetButton.getAttribute('data-is-expired') === 'true';
                var userType = "<?php echo $userType; ?>";

                if (isExpired) {
                    event.preventDefault();
                    return;
                }

                if (userType === 'jobseeker') {
                    // This case is typically handled by the href of the <a> tag directly if it's not a button
                    // But for consistency and if it's a button, explicitly redirect
                    window.location.href = 'apply_page.php?job_id=' + jobId;
                } else if (userType === 'employer') {
                    event.preventDefault(); // Employers should not apply
                } else {
                    // Guest user: open login modal
                    event.preventDefault();
                    var jobseekerRegistrationModal = new bootstrap.Modal(document.getElementById('jobseekerRegistrationModal'));
                    jobseekerRegistrationModal.show();
                }
            }
        });
    </script>
</body>

</html>