<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Admin Dashboard - Haramaya University</title>
<link rel="stylesheet" href="css/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <div class="brand">
            <img src="photo_2025-12-04_08-04-08.jpg" alt="logo" class="logo">
            <div>
                <h1 class="site-title">Admin Dashboard</h1>
                <div class="site-subtitle">Haramaya University</div>
            </div>
        </div>
        <nav class="main-nav">
            <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
            <a href="api/admin/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </div>
</header>

<main class="container">

    <section class="card" style="margin-bottom:1rem;">
        <h2><i class="fa-solid fa-envelope"></i> Contact Messages</h2>
        <p>View and manage messages sent from the website contact page.</p>
    </section>

    <section class="card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            require_once "config/db.php"; // make sure this path is correct
            try {
                $stmt = $pdo->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC");
                $stmt->execute();
                $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if($messages){
                    foreach($messages as $msg){
                        echo "<tr>
                            <td>".htmlspecialchars($msg['name'])."</td>
                            <td>".htmlspecialchars($msg['email'])."</td>
                            <td>".htmlspecialchars($msg['message'])."</td>
                            <td>".htmlspecialchars($msg['created_at'])."</td>
                            <td>
                                <form method='POST' action='api/admin/delete_message.php' onsubmit='return confirm(\"Are you sure?\");'>
                                    <input type='hidden' name='id' value='".intval($msg['id'])."'>
                                    <button type='submit' class='btn btn-sm btn-danger'><i class='fa-solid fa-trash'></i> Delete</button>
                                </form>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No messages found.</td></tr>";
                }
            } catch (PDOException $e) {
                echo "<tr><td colspan='5'>Error fetching messages.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </section>

</main>

<footer class="site-footer">
    <div class="container">
        <small>© Haramaya University — Admin Panel</small>
    </div>
</footer>

</body>
</html>
