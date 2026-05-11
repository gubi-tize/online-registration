<?php
session_start();
header('Content-Type: application/json');
require_once "../config/db.php";

try {
    $stmt = $pdo->query("SELECT * FROM courses");
    $courses = $stmt->fetchAll();
    echo json_encode(['success'=>true, 'data'=>$courses]);
} catch (PDOException $e) {
    echo json_encode(['success'=>false, 'message'=>$e->getMessage()]);
}
