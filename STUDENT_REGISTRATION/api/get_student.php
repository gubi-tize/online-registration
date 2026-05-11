<?php
session_start();
header('Content-Type: application/json');
require_once "../config/db.php"; // adjust path if necessary

if (!isset($_SESSION['student_id'])) {
    echo json_encode(["success"=>false,"message"=>"Not logged in"]);
    exit;
}

$studentId = $_SESSION['student_id'];
$stmt = $pdo->prepare("SELECT * FROM students WHERE studentId = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    echo json_encode(["success"=>false,"message"=>"Student not found"]);
    exit;
}

echo json_encode(["success"=>true,"student"=>$student]);
