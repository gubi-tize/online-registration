<?php
header('Content-Type: application/json');
require_once "config/db.php";
session_start();

if(!isset($_SESSION['student_id'])){
    echo json_encode(['success'=>false,'message'=>"Not logged in"]);
    exit;
}

if($_SERVER['REQUEST_METHOD']!=='POST'){
    echo json_encode(['success'=>false,'message'=>"Invalid request"]);
    exit;
}

$studentId=$_SESSION['student_id'];
$courseId=intval($_POST['courseId']);

mysqli_query($conn,"DELETE FROM student_courses WHERE studentId='$studentId' AND courseId='$courseId'");
echo json_encode(['success'=>true,'message'=>"Course removed"]);
?>
