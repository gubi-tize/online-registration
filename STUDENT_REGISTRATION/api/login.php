<?php
header('Content-Type: application/json');
session_start();
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success"=>false,"message"=>"Invalid request"]);
    exit;
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    echo json_encode(["success"=>false,"message"=>"All fields are required"]);
    exit;
}

// Fetch student by username
$stmt = $pdo->prepare("SELECT * FROM students WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user) {
    echo json_encode(["success"=>false,"message"=>"Username not found"]);
    exit;
}

if (!password_verify($password, $user['password'])) {
    echo json_encode(["success"=>false,"message"=>"Incorrect password"]);
    exit;
}

// Login success
$_SESSION['student_id'] = $user['studentId'];
$_SESSION['student_name'] = $user['fullName'];

echo json_encode(["success"=>true,"message"=>"Login successful"]);
