<?php
session_start();
require_once "config/db.php";
$studentId = $_SESSION['studentId'];

if(isset($_FILES['doc'])){
    $name = $_FILES['doc']['name'];
    move_uploaded_file($_FILES['doc']['tmp_name'], "uploads/$name");
    mysqli_query($conn,"INSERT INTO documents(studentId,fileName) VALUES('$studentId','$name')");
}

$docs = mysqli_query($conn,"SELECT * FROM documents WHERE studentId='$studentId'");
?>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="doc" required>
    <button>Upload</button>
</form>

<h3>Your Documents</h3>
<?php while($d=mysqli_fetch_assoc($docs)): ?>
    <p><?= $d['fileName'] ?></p>
<?php endwhile; ?>
