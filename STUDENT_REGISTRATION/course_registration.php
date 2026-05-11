<?php
session_start();
require_once "config/db.php";
$studentId = $_SESSION['studentId'];

$courses = mysqli_query($conn,"SELECT * FROM courses");

if(isset($_POST['courseId'])){
    $cid = $_POST['courseId'];
    mysqli_query($conn,"
        INSERT INTO student_courses(studentId,courseId)
        VALUES('$studentId','$cid')
    ");
}
?>
<form method="POST">
<?php while($c=mysqli_fetch_assoc($courses)): ?>
    <button name="courseId" value="<?= $c['id'] ?>">
        <?= $c['code'] ?> - <?= $c['title'] ?>
    </button><br>
<?php endwhile; ?>
</form>
