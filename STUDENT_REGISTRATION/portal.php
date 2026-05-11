<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Portal - Haramaya University</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <div class="brand">
            <h1 class="site-title">Student Portal System</h1>
            <div class="site-subtitle">Haramaya University</div>
        </div>
        <nav class="main-nav">
            <a href="portal.php"><i class="fa-solid fa-house"></i> Home</a>
            <a href="#" id="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </div>
</header>

<main class="dashboard-sidebar-layout container">

    <!-- Sidebar -->
    <aside class="dashboard-sidebar">
        <div class="sidebar-header">Menu</div>
        <nav class="sidebar-nav">
            <div class="sidebar-nav-item active" data-page="dashboard">Dashboard</div>
            <div class="sidebar-nav-item" data-page="profile">Profile</div>
            <div class="sidebar-nav-item" data-page="courses">Course Registration</div>
            <div class="sidebar-nav-item" data-page="registered">Registered Courses</div>
            <div class="sidebar-nav-item" data-page="financial">Financial</div>
        </nav>
    </aside>

    <!-- Main Content -->
    <section class="dashboard-main" id="portal-app">
        <!-- Content will be injected by portal.js -->
    </section>

</main>

<footer class="site-footer">
    <div class="container">
        <small>© Haramaya University — Student Portal</small>
    </div>
</footer>

<script type="module" src="js/portal.js"></script>
</body>
</html>
