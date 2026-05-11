<?php
session_start();
require_once "config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin-login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

$stmt = $pdo->prepare(
    "SELECT id, username, password 
     FROM admins 
     WHERE username = ? 
     LIMIT 1"
);

$stmt->execute([$username]);
$admin = $stmt->fetch();

if (!$admin || hash('sha256', $password) !== $admin['password']) {
    die("Invalid username or password");
}

$_SESSION['admin_id'] = $admin['id'];
$_SESSION['admin_username'] = $admin['username'];

header("Location: admin-dashboard.php");
exit;
