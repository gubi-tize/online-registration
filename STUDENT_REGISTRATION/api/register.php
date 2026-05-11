<?php
header('Content-Type: application/json');
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success"=>false,"message"=>"Invalid request"]);
    exit;
}

$required = [
    'fullName','age','dob','gender','nationality','email','phone',
    'fatherName','motherName','department','year','semester','username','password'
];

foreach ($required as $r) {
    if (empty($_POST[$r])) {
        echo json_encode(["success"=>false,"message"=>"Missing field: $r"]);
        exit;
    }
}

$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Check duplicate username/email
$stmt = $pdo->prepare("SELECT id FROM students WHERE username = ? OR email = ?");
$stmt->execute([$_POST['username'], $_POST['email']]);
if ($stmt->rowCount() > 0) {
    echo json_encode(["success"=>false,"message"=>"Username or email already exists"]);
    exit;
}

// Generate studentId
$stmt = $pdo->query("SELECT COUNT(*) as total FROM students");
$count = $stmt->fetch();
$studentId = "HU".date("y").str_pad($count['total']+1,4,"0",STR_PAD_LEFT);

// Insert new student
$sql = "INSERT INTO students 
(studentId, fullName, age, dob, gender, nationality, email, phone, fatherName, motherName, department, year, semester, username, password, createdAt)
VALUES 
(:studentId, :fullName, :age, :dob, :gender, :nationality, :email, :phone, :fatherName, :motherName, :department, :year, :semester, :username, :password, NOW())";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':studentId'   => $studentId,
    ':fullName'    => $_POST['fullName'],
    ':age'         => $_POST['age'],
    ':dob'         => $_POST['dob'],
    ':gender'      => $_POST['gender'],
    ':nationality' => $_POST['nationality'],
    ':email'       => $_POST['email'],
    ':phone'       => $_POST['phone'],
    ':fatherName'  => $_POST['fatherName'],
    ':motherName'  => $_POST['motherName'],
    ':department'  => $_POST['department'],
    ':year'        => $_POST['year'],
    ':semester'    => $_POST['semester'],
    ':username'    => $_POST['username'],
    ':password'    => $password
]);

echo json_encode(["success"=>true,"message"=>"Registration successful"]);
