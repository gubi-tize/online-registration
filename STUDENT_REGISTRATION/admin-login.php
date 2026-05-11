<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Login - Haramaya University</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <h1 class="site-title">Admin Login</h1>
        <nav class="main-nav">
            <a href="index.php">Home</a>
        </nav>
    </div>
</header>

<main class="container">
    <div class="auth-container card">
        <h2>Admin Login</h2>

        <form action="admin-login-process.php" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required autocomplete="off">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required autocomplete="off">
            </div>

            <button class="btn" type="submit">Login</button>
        </form>
    </div>
</main>

</body>
</html>
