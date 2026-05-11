<?php
session_start();
header('Content-Type: application/json');
require_once "../config/db.php";

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['success'=>false,'message'=>'Not logged in']);
    exit;
}

$studentId = $_SESSION['student_id'];
$courseId = $_POST['courseId'] ?? null;

if (!$courseId) {
    echo json_encode(['success'=>false,'message'=>'Course ID missing']);
    exit;
}

// Check if already registered
$stmt = $pdo->prepare("SELECT * FROM registered_courses WHERE studentId=? AND courseId=?");
$stmt->execute([$studentId, $courseId]);
if ($stmt->rowCount() > 0) {
    echo json_encode(['success'=>false,'message'=>'You have already registered this course']);
    exit;
}

// Register the course
$stmt = $pdo->prepare("INSERT INTO registered_courses (studentId, courseId) VALUES (?, ?)");
if ($stmt->execute([$studentId, $courseId])) {
    echo json_encode(['success'=>true,'message'=>'Course registered successfully']);
} else {
    echo json_encode(['success'=>false,'message'=>'Registration failed']);
}
