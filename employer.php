<?php
session_start();

// Check if either company_name or full_name is available
$user_name = isset($_SESSION['company_name']) ? $_SESSION['company_name'] : (isset($_SESSION['full_name']) ? $_SESSION['full_name'] : null);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recurit</title>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"
        integrity="sha384-oWrsaq8VDZLvTroj5fL2T92+EnfUq1Ed0xOY8BQKqkZIK7Wa+GQ94P7Lf0A/QKP5"
        crossorigin="anonymous"></script>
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
    <div class="container mt-4" id="jobForm">
        <h2 class="text-center mb-4">Employer Dashboard</h2>
        <div class="mb-3">
            <label id="jobStep" class="form-label">Enter job title:</label>
            <input type="text" id="jobInput" class="form-control" placeholder="Enter job title">
            <button class="btn btn-primary mt-2 w-100" id="nextStepBtn" onclick="nextStep()">Next</button>
        </div>
        <ul id="skills-list" class="list-group mb-3"></ul>
    </div>

    <div class="container mt-4">
        <h3>Job List</h3>
        <div id="job-container" class="row"></div>
    </div>

    <script>
        let jobs = [];
        let currentJob = {
            title: "",
            skills: [],
            description: "",
            applicants: []
        };
        let step = 0;

        function nextStep() {
            let input = document.getElementById("jobInput").value.trim();

            if (!input && step !== 1) return;

            if (step === 0) {

                currentJob.title = input;
                document.getElementById("jobStep").innerText = "Enter Technical Skills (Press Enter to add each skill):";
                document.getElementById("jobInput").setAttribute("placeholder", "Type a skill and press Enter");
                document.getElementById("jobInput").value = "";
                document.getElementById("jobInput").addEventListener("keydown", handleSkillInput);
                step++;
            } else if (step === 1) {

                document.getElementById("jobStep").innerText = "Enter job description:";
                document.getElementById("jobInput").setAttribute("placeholder", "Enter job description");
                document.getElementById("jobInput").removeEventListener("keydown", handleSkillInput);
                document.getElementById("jobInput").value = "";
                step++;
            } else if (step === 2) {

                currentJob.description = input;
                jobs.push(currentJob);
                renderJobs();
                resetForm();
            }
        }

        function handleSkillInput(event) {
            if (event.key === "Enter") {
                event.preventDefault();
                let skill = document.getElementById("jobInput").value.trim();
                if (!skill) return;
                currentJob.skills.push(skill);

                document.getElementById("skills-list").innerHTML += `<li class='list-group-item'>${skill}</li>`;
                document.getElementById("jobInput").value = "";
            }
        }

        function resetForm() {
            currentJob = {
                title: "",
                skills: [],
                description: "",
                applicants: []
            };
            step = 0;
            document.getElementById("jobStep").innerText = "Enter job title:";
            document.getElementById("jobInput").setAttribute("placeholder", "Enter job title");
            document.getElementById("jobInput").value = "";
            document.getElementById("skills-list").innerHTML = "";
            document.getElementById("nextStepBtn").setAttribute("onclick", "nextStep()");
        }

        function renderJobs() {
            let jobContainer = document.getElementById("job-container");
            jobContainer.innerHTML = "";
            jobs.forEach((job, index) => {
                let jobCard = document.createElement("div");
                jobCard.classList.add("col-md-6");
                jobCard.innerHTML = `
          <div class="job-card">
            <h5>${job.title}</h5>
            <p><strong>Skills:</strong></p>
            <ul>${job.skills.map(skill => `<li>${skill}</li>`).join('')}</ul>
            <p><strong>Description:</strong> ${job.description}</p>
            <p><strong>Applicants:</strong></p>
            <ul id="applicant-list-${index}" class="applicant-list">
              ${job.applicants.length > 0 ? job.applicants.map(a => `<li>${a}</li>`).join('') : `<li class="no-applicants">No applicants yet</li>`}
            </ul>
          </div>
        `;
                jobContainer.appendChild(jobCard);
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>





</body>