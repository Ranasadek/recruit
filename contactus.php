<?php
session_start();
// This line is for the navbar, to know if a user is logged in.
$user_name = isset($_SESSION['company_name']) ? $_SESSION['company_name'] : (isset($_SESSION['full_name']) ? $_SESSION['full_name'] : null);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Recruit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="navBarStyle.css">
    
    <style>
        body {
            background-color: #e7f3fe; /* Light blue background to match the theme */
        }

        .contact-header {
            text-align: center;
            padding: 4rem 1rem;
            background: linear-gradient(90deg, rgb(50, 102, 181), rgb(62, 110, 181));
            color: #ffffff;
            border-radius: 0 0 30px 30px;
        }

        .contact-header h1 {
            font-weight: 700;
            font-size: 3rem;
        }

        .contact-header p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 1rem auto 0;
            opacity: 0.9;
        }

        .contact-card {
            margin-top: -60px; /* Pull the card up into the header for a modern overlap effect */
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: none;
            overflow: hidden; /* Ensures the inner content respects the border radius */
        }

        .contact-form-section {
            padding: 2.5rem;
        }

        .contact-details-section {
            background-color: #f8f9fa; /* A slightly off-white for the details panel */
            padding: 2.5rem;
        }

        .contact-details-section h3 {
            color: #0056b3; /* Theme blue for headings */
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        
        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .contact-item .icon {
            font-size: 1.5rem;
            color: #007bff;
            margin-right: 1rem;
            width: 40px;
            text-align: center;
        }

        .contact-item .details p {
            margin: 0;
            line-height: 1.6;
            color: #495057;
        }
        
        .contact-item .details p strong {
            color: #343a40;
        }

        .form-label {
            font-weight: 500;
            color: #343a40;
        }

        .form-control {
            border-radius: 0.5rem;
            border: 1px solid #ced4da;
            padding: 0.75rem 1rem;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .btn-submit {
            background-color: #007bff;
            border-color: #007bff;
            color: white;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #0056b3;
            border-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

    </style>
</head>

<body>

    <?php include('navBar.php'); ?>

    <div class="contact-header">
        <h1>Get In Touch</h1>
        <p>Have a question or feedback? We'd love to hear from you. Fill out the form below or use our contact details to reach out.</p>
    </div>

    <div class="container my-5">
        <div class="card contact-card">
            <div class="row g-0">
                
                <div class="col-lg-7 contact-form-section">
                    <h2 class="mb-4">Send us a Message</h2>
                    <form id="contactForm" novalidate>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="contactName" class="form-label">Your Name</label>
                                <input type="text" class="form-control" id="contactName" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Your Email</label>
                                <input type="email" class="form-control" id="email" placeholder="you@example.com" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" placeholder="e.g., Question about job postings" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Your Message</label>
                            <textarea class="form-control" id="message" rows="5" placeholder="Write your message here..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-submit w-100">Submit Message</button>
                    </form>
                </div>

                <div class="col-lg-5 contact-details-section">
                    <h3>Contact Details</h3>
                    
                    <div class="contact-item">
                        <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="details">
                            <p><strong>Address:</strong><br>12th Street, 6th of October City,<br>Cairo, Egypt</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="icon"><i class="fas fa-phone-alt"></i></div>
                        <div class="details">
                            <p><strong>Phone:</strong><br>+20 105 325 0000</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="icon"><i class="fas fa-envelope"></i></div>
                        <div class="details">
                            <p><strong>Email:</strong><br>contact@recruit.com</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <?php include('user_modal.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>