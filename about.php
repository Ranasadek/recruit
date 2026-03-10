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
    <title>about</title>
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
    <style>
        .recruiter-section {
            padding: 50px;
            background-color: white;
            /* margin-top: 52px; */
        }

        .recruiter-section3 {
            padding: 21px;
            background-color: white;

        }

        .row.align-items-center1 {
            margin-top: 83px;
        }

        .recruiter-section2 {
            padding: 21px;
            /* background-color: #e9ecef; */
            /* margin-top: 40px; */
        }

        .col-md-8 {
            margin-left: 89px;
        }

        .apply-btn {
            margin-top: 20px;
        }

        .btn-primary {
            color: #fff;
            background-color: rgb(50, 102, 181);
            border-color: rgb(50, 102, 181);
        }

        @media (min-width: 768px) {
            .col-md-8 {
                -ms-flex: 0 0 66.666667%;
                flex: 0 0 66.666667%;
                max-width: 43.666667%;
            }
        }


        @media (min-width: 1200px) {

            .container,
            .container-lg,
            .container-md,
            .container-sm,
            .container-xl {
                max-width: 1033px;
            }
        }

        img.upload-img {
            width: 20%;
        }

        .col-md-5.upload {
            width: 40%;

            margin-left: -235px;
        }

        .col-md-7.description {
            margin-left: 30px;
        }

        button.btn.btn-primary {
            margin-left: 1px;
        }

        body {
            background-color: rgb(203, 213, 227);
        }
    </style>
</head>

<body>
    <?php include('navBar.php'); ?>

    <div class="recruiter-section">
        <div class="row align-items-center1">
            <div class="col-md-8 text-section">
                <h2 class="font-weight-bold">Who Are We ?</h2>
                <p class="mt-4">
                    Recruiter is a job-search platform designed to connect you with
                    your ideal job quickly and efficiently. It offers specialized tests
                    tailored to each position,
                    helping you demonstrate your skills directly to potential employers.
                    With Recruiter, you can showcase your abilities up front, boosting your chances of landing the perfect role.
                    Say goodbye to long application processes and let Recruiter bring you one step closer to your next career move.
                </p>
                <!-- <button class="btn btn-primary apply-btn">Apply Now</button> -->
            </div>
            <div class="col-md-4 text-center logo-section">
                <img src="ea4eef2f694bdb96c3331793ca76897d.png" alt="Illustration" style=" width: 490px;margin-left: 64px;">
            </div>
        </div>
    </div>
    <div class="recruiter-section2">
        <div class="row align-items-center">
            <div class="col-md-8 text-section">
                <h2 class="font-weight-bold">What We Do</h2>
                <p class="mt-4">
                    Recruiter is a job-search platform designed to connect you with your ideal job quickly and efficiently. It offers specialized tests tailored to each position, helping you demonstrate your skills directly to potential employers. With Recruiter, you can showcase your abilities up front, boosting your chances of landing the perfect role. Say goodbye to long application processes and let Recruiter bring you one step closer to your next career move.</p>
            </div>
            <div class="col-md-4 text-center logo-section">
                <img src="12547a9efdf31a6dfd8f93b2caa56693.png" alt="Illustration">
            </div>
        </div>
    </div>
    <div class="recruiter-section3">
        <div class="row align-items-center">
            <div class="col-md-8 text-section">
                <h2 class="font-weight-bold">Who Are We ?</h2>
                <p class="mt-4">
                    Recruiter is a job-search platform designed to connect you with
                    your ideal job quickly and efficiently. It offers specialized tests
                    tailored to each position,
                    helping you demonstrate your skills directly to potential employers.
                    With Recruiter, you can showcase your abilities up front, boosting your chances of landing the perfect role.
                    Say goodbye to long application processes and let Recruiter bring you one step closer to your next career move.
                </p>
                <!-- <button class="btn btn-primary apply-btn">Apply Now</button> -->
            </div>
            <div class="col-md-4 text-center logo-section">
                <img src="90371c506e5faa5360c26d9f5b3f900f.png" alt="Illustration" style="width: 115%;margin-left: 52px;">
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    <footer>
        <div class="container text-center">
            <div class="mt-3">
                <p>© 2025 JobPortal. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

</body>

</html>