<?php
session_start();
header('Content-Type: application/json');
require_once "../config/db.php";

if (!isset($_SESSION['student_id'])) {
    echo json_encode(["success"=>false,"message"=>"Not logged in"]);
    exit;
}

$studentId = $_SESSION['student_id'];

$stmt = $pdo->prepare("SELECT description, amount, status FROM financial WHERE studentId=?");
$stmt->execute([$studentId]);
$records = $stmt->fetchAll();

echo json_encode(["success"=>true,"data"=>$records]);
