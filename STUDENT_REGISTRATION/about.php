<?php
session_start();
$loggedIn = isset($_SESSION['student_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>About - Haramaya University</title>
<link rel="stylesheet" href="css/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <div class="brand">
            <img src="photo_2025-12-04_08-04-08.jpg" alt="logo" class="logo">
            <div>
                <h1 class="site-title">Haramaya University</h1>
                <div class="site-subtitle">Student Portal System</div>
            </div>
        </div>

        <nav class="main-nav">
            <a href="<?= $loggedIn ? 'portal.php' : 'index.php' ?>">
                <i class="fa-solid fa-house"></i> Home
            </a>
            <a href="contact.php"><i class="fa-solid fa-envelope"></i> Contact</a>
            <?php if(!$loggedIn): ?>
                <a href="admin-login.php"><i class="fa-solid fa-user-shield"></i> Admin Login</a>
            <?php else: ?>
                <a href="portal.php"><i class="fa-solid fa-graduation-cap"></i> Portal</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container">
    <div class="card">
        <h2>About the Student Portal</h2>

        <p>
            The Haramaya University Student Portal System is a secure, session-based
            web application designed to support students throughout their academic journey.
        </p>

        <h4>Current Features</h4>
        <ul>
            <li>Student authentication and session management</li>
            <li>Personal dashboard with welcome message</li>
            <li>Student profile viewing (registration data)</li>
            <li>Course registration module</li>
            <li>Registered courses overview</li>
            <li>Financial section (placeholder for future development)</li>
        </ul>

        <h4>Technology</h4>
        <p>
            The system is built using PHP, MySQL, JavaScript, HTML, and CSS,
            following a clean separation between frontend and backend logic.
        </p>

        <h4>Goal</h4>
        <p>
            To provide a scalable and user-friendly academic portal that can be
            expanded with grading, payment, and notification systems.
        </p>
    </div>
</main>

<footer class="site-footer">
    <div class="container">
        <small>© Haramaya University — Student Portal</small>
    </div>
</footer>

</body>
</html>
