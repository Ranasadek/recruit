<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user_name_display = null;
$userType = $_SESSION['user_type'] ?? null;

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    if ($userType === 'employer' && isset($_SESSION['company_name'])) {
        $user_name_display = $_SESSION['full_name'];
    } elseif ($userType === 'jobseeker' && isset($_SESSION['full_name'])) {
        $user_name_display = $_SESSION['full_name'];
    }
}
?>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php"> <img src="R-Icon-White(1).png" alt="Recruit Logo"> </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">

                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                    <?php if ($userType === 'jobseeker'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="test.php">
                                <i class="fas fa-flask"></i> <span>Test</span>
                            </a>
                        </li>
                    <?php elseif ($userType === 'employer'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="Dashboard/index.php">
                                <i class="fas fa-chart-line"></i> <span>Dashboard</span>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">
                        <i class="fas fa-info-circle"></i> <span>About</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contactus.php">
                        <i class="fas fa-paper-plane"></i> <span>Contact Us</span>
                    </a>
                </li>

                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="fas fa-bell"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                id="notification-count" style="display: none;">
                                <span class="visually-hidden">unread messages</span>
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end p-2" aria-labelledby="notificationDropdown"
                            id="notification-list" style="width: 350px; max-height: 400px; overflow-y: auto;">
                            <li><span class="dropdown-item text-center text-muted">Loading...</span></li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#continueModal">
                            <i class="fas fa-sign-in-alt"></i> <span>Login/Sign Up</span>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($user_name_display); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <?php if ($userType === 'jobseeker'): ?>
                                <li><a class="dropdown-item" href="jobseeker_profile.php">My Profile</a></li>
                            <?php elseif ($userType === 'employer'): ?>
                                <li><a class="dropdown-item" href="employer_profile.php">Company Profile</a></li>
                            <?php endif; ?>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<script src="notifications.js"></script>