<?php
header('Content-Type: application/json');
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false]);
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    echo json_encode(["success" => false, "msg" => "All fields required"]);
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO contact_messages (name, email, message)
     VALUES (?, ?, ?)"
);
$stmt->execute([$name, $email, $message]);

echo json_encode(["success" => true]);
