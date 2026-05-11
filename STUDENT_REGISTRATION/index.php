<?php
session_start();

/* If student is logged in, index.php is NOT allowed */
if (isset($_SESSION['student_id'])) {
    header("Location: portal.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Haramaya University - Student Portal</title>

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <div class="brand">
            <img src="photo_2025-12-04_08-04-08.jpg" alt="Haramaya University Logo" class="logo">
            <div>
                <h1 class="site-title">Haramaya University</h1>
                <div class="site-subtitle">Student Portal System</div>
            </div>
        </div>

        <nav class="main-nav">
            <a href="index.php" id="home-link">
                <i class="fa-solid fa-house"></i> Home
            </a>
            <a href="about.php">
                <i class="fa-solid fa-info-circle"></i> About
            </a>
            <a href="contact.php">
                <i class="fa-solid fa-envelope"></i> Contact
            </a>
            <a href="admin-login.php" id="admin-link" class="admin-link">
                <i class="fa-solid fa-user-shield"></i> Admin Login
            </a>
        </nav>
    </div>
</header>

<main id="app" class="container main-app">

    <!-- HERO -->
    <section class="hero">
        <h2><i class="fa-solid fa-graduation-cap"></i> Welcome to Haramaya University</h2>
        <p>Your gateway to academic excellence and future success.</p>

        <div class="hero-actions">
            <button id="go-login" class="btn">
                <i class="fa-solid fa-right-to-bracket"></i> Student Sign In
            </button>
            <button id="go-register" class="btn btn-outline">
                <i class="fa-solid fa-user-plus"></i> New Student? Register
            </button>
        </div>
    </section>

    <!-- WHY CHOOSE HARAMAYA UNIVERSITY -->
    <section class="why-hu">
        <h2 style="text-align:center;color:var(--primary);margin-bottom:1.5rem;">
            Why Choose Haramaya University?
        </h2>

        <div class="why-grid">

            <div class="why-card">
                <h3><i class="fa-solid fa-graduation-cap"></i> Academic Excellence</h3>
                <p>
                    Haramaya University delivers quality education through
                    experienced instructors and strong academic programs.
                </p>
            </div>

            <div class="why-card">
                <h3><i class="fa-solid fa-globe"></i> Diverse Campus Life</h3>
                <p>
                    A multicultural environment where students from different
                    backgrounds learn, grow, and collaborate.
                </p>
            </div>

            <div class="why-card">
                <h3><i class="fa-solid fa-laptop-code"></i> Modern Student Portal</h3>
                <p>
                    Access your profile, register courses, and manage academic
                    activities through a modern digital system.
                </p>
            </div>

            <div class="why-card">
                <h3><i class="fa-solid fa-rocket"></i> Career & Research Opportunities</h3>
                <p>
                    Research programs, internships, and partnerships prepare
                    students for real-world success.
                </p>
            </div>

            <div class="why-card">
                <h3><i class="fa-solid fa-school"></i> Trusted Institution</h3>
                <p>
                    One of Ethiopia’s respected universities with a strong
                    academic and institutional reputation.
                </p>
            </div>

        </div>
    </section>

    <!-- Login/Register forms -->
    <section id="auth-area">

        <!-- LOGIN FORM -->
        <div id="login-form" class="auth-form card hidden">
            <h2>Student Sign In</h2>
            <form id="student-login">
                <div class="form-group"><label>Username</label><input type="text" name="username" required></div>
                <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                <div class="form-actions">
                    <button type="submit" class="btn">Login</button>
                </div>
            </form>
            <div class="form-message" id="login-message"></div>
        </div>

        <!-- REGISTER FORM -->
        <div id="register-form" class="auth-form card hidden">
            <h2>New Student Registration</h2>
            <form id="student-register">

                <!-- PERSONAL INFORMATION -->
                <fieldset class="form-section">
                    <legend>Personal Information</legend>
                    <div class="form-group"><label>Full Name</label><input type="text" name="fullName" required></div>
                    <div class="form-group"><label>Age</label><input type="number" name="age" required></div>
                    <div class="form-group"><label>Date of Birth</label><input type="date" name="dob" required></div>
                    <div class="form-group"><label>Gender</label><input type="text" name="gender" required></div>
                    <div class="form-group"><label>Nationality</label><input type="text" name="nationality" required></div>
                    <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
                    <div class="form-group"><label>Phone</label><input type="text" name="phone" required></div>
                </fieldset>

                <!-- FAMILY INFORMATION -->
                <fieldset class="form-section">
                    <legend>Family Information</legend>
                    <div class="form-group"><label>Father's Name</label><input type="text" name="fatherName" required></div>
                    <div class="form-group"><label>Mother's Name</label><input type="text" name="motherName" required></div>
                </fieldset>

                <!-- ACADEMIC INFORMATION -->
                <fieldset class="form-section">
                    <legend>Academic Information</legend>
                    <div class="form-group"><label>Department</label><input type="text" name="department" required></div>
                    <div class="form-group"><label>Year</label><input type="text" name="year" required></div>
                    <div class="form-group"><label>Semester</label><input type="text" name="semester" required></div>
                </fieldset>

                <!-- ACCOUNT INFORMATION -->
                <fieldset class="form-section">
                    <legend>Account Information</legend>
                    <div class="form-group"><label>Username</label><input type="text" name="username" required></div>
                    <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                </fieldset>

                <div class="form-actions">
                    <button type="submit" class="btn">Register</button>
                </div>

            </form>
            <div class="form-message" id="register-message"></div>
        </div>

    </section>

</main>

<footer class="site-footer">
    <div class="container">
        <small>© Haramaya University — Student Portal</small>
    </div>
</footer>

<!-- SESSION CHECK -->
<script>
document.addEventListener('DOMContentLoaded', async () => {
    try {
        const res = await fetch('api/check_session', { credentials: 'include' });
        const data = await res.json();

        const homeLink = document.getElementById('home-link');
        const adminLink = document.getElementById('admin-link');

        if (data.loggedIn) {
            homeLink.href = 'portal.php';
            if (adminLink) adminLink.style.display = 'none';
        }
    } catch (err) {
        console.error('Session check failed', err);
    }
});
</script>

<!-- MAIN JS -->
<script type="module" src="js/main.js"></script>

</body>
</html>
