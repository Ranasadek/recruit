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
    <title>Start Your Skills Test - Recruit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="navBarStyle.css">
    <style>
        /* Additional styles for this page specifically */
        body {
            background-color: #e7f3fe;
            /* Consistent light blue background */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            /* Reset default margin */
        }

        .main-content {
            flex-grow: 1;
            display: flex;
            align-items: center;
            /* Vertically center content */
            justify-content: center;
            /* Horizontally center content */
            padding-bottom: 70px;
            /* Space for the footer */
        }

        .test-cta-container {
            max-width: 650px;
            background: #ffffff;
            /* White background for the box */
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin-top: 20px;
            /* Adjusted margin */
            margin-bottom: 20px;
        }

        .test-cta-container h2 {
            color: #0056b3;
            /* Dark blue for heading */
            font-weight: bold;
            margin-bottom: 20px;
            font-size: 2rem;
        }

        .test-cta-container p {
            color: #5a7184;
            /* Softer text color */
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .btn-verify-skills {
            background-color: #007bff;
            /* Primary blue */
            color: white;
            border: none;
            padding: 15px 35px;
            font-size: 1.2rem;
            font-weight: bold;
            border-radius: 50px;
            /* Pill-shaped button */
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            text-decoration: none;
            /* For anchor tag */
            display: inline-block;
            /* For anchor tag */
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
        }

        .btn-verify-skills:hover {
            background-color: #0056b3;
            /* Darker blue on hover */
            color: white;
            /* Ensure text color remains white */
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 91, 179, 0.4);
        }

        .btn-verify-skills:active {
            transform: translateY(0);
        }

        .btn-verify-skills .fas {
            margin-right: 10px;
            animation: rocketLaunch 1.5s infinite ease-in-out;
        }

        @keyframes rocketLaunch {
            0% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-5px) rotate(5deg);
            }

            100% {
                transform: translateY(0) rotate(0deg);
            }
        }

        /* Footer styling (ensure it's consistent or defined in navBarStyle.css) */
        footer {
            background-color: #343a40;
            color: white;
            padding: 20px 0;
            width: 100%;
            /* position: fixed; */
            /* Remove if causing overlap */
            /* bottom: 0; */
            /* Remove if causing overlap */
            text-align: center;
            margin-top: auto;
            /* Pushes footer to bottom if content is short */
        }

        footer a {
            color: #17a2b8;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* Ensure navBar styles from navBarStyle.css are applied */
    </style>
</head>

<body>
    <?php
    include('config.php'); // Database config (may not be needed directly on this page anymore)
    include('navBar.php'); // Your navigation bar

    // The search-related PHP block from the original test.php is removed as it's not relevant for this page's new purpose.
    // If you still need search functionality on other pages, it should be handled there.
    ?>

    <div class="main-content">
        <div class="test-cta-container">
            <h2>Ready to Prove Your Skills?</h2>
            <p>
                Step up and showcase your technical expertise! Our AI-powered assessments
                are designed to help you stand out. Click the button below to begin.
            </p>
            <a href="4 lastst/index.html" class="btn-verify-skills">
                <i class="fas fa-rocket"></i> Launch Your Skill Test!
            </a>
        </div>
    </div>

    <footer>
        <div class="container text-center">
            <p class="mb-0">&copy; <?php echo date("Y"); ?> Recruit. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php include('user_modal.php'); // Include modals if they are used by the navbar 
    ?>

</body>

</html>