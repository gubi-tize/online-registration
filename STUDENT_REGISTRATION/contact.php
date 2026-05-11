<?php
session_start();
$loggedIn = isset($_SESSION['student_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contact - Haramaya University</title>

<link rel="stylesheet" href="css/style.css">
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
            <?php if($loggedIn): ?>
                <a href="portal.php"><i class="fa-solid fa-house"></i> Home</a>
                <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            <?php else: ?>
                <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
                <a href="about.php"><i class="fa-solid fa-info-circle"></i> About</a>
                <a href="admin-login.php"><i class="fa-solid fa-user-shield"></i> Admin Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container">
    <div class="card">
        <h2><i class="fa-solid fa-envelope"></i> Contact Us</h2>

        <p>
            If you have questions, feedback, or technical issues related to the
            Student Portal System, please contact us using the form below.
        </p>

        <p>
            <strong>Email:</strong> it-support@haramaya.edu.et<br>
            <strong>Phone:</strong> +251 46 1234567
        </p>

        <!-- CONTACT FORM -->
        <form id="contact-form">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Message</label>
                <textarea name="message" rows="4" required></textarea>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">
                    <i class="fa-solid fa-paper-plane"></i> Send
                </button>
            </div>
        </form>

        <!-- SUCCESS / ERROR MESSAGE -->
        <p id="contact-msg" style="margin-top:10px;font-weight:600;"></p>
    </div>
</main>

<footer class="site-footer">
    <div class="container">
        <small>© Haramaya University — Student Portal</small>
    </div>
</footer>

<!-- JAVASCRIPT -->
<script>
document.getElementById('contact-form').addEventListener('submit', async function(e){
    e.preventDefault();

    const msg = document.getElementById('contact-msg');

    const res = await fetch('api/contact_process.php', {
        method: 'POST',
        body: new FormData(this)
    });

    const data = await res.json();

    if (data.success) {
        msg.textContent = "Message sent successfully!";
        msg.style.color = "green";
        this.reset();
    } else {
        msg.textContent = "Failed to send message. Try again.";
        msg.style.color = "red";
    }
});
</script>

</body>
</html>
