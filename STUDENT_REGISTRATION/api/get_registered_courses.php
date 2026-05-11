<?php
session_start();
header('Content-Type: application/json');
require_once "../config/db.php";

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['success'=>false,'message'=>'Not logged in']);
    exit;
}

$studentId = $_SESSION['student_id'];

$stmt = $pdo->prepare("SELECT c.code, c.title FROM registered_courses r 
                       JOIN courses c ON r.courseId = c.id 
                       WHERE r.studentId=?");
$stmt->execute([$studentId]);
$courses = $stmt->fetchAll();

echo json_encode(['success'=>true,'data'=>$courses]);
