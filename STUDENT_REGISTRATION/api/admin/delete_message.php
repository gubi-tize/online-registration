<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(["success" => false]);
    exit;
}

require_once '../../config/db.php';

$id = $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(["success" => false]);
    exit;
}

$stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
$success = $stmt->execute([$id]);

echo json_encode(["success" => $success]);
