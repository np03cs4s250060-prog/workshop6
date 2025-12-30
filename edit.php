<?php
include "db.php";

$id = $_GET["id"];

$sql = "SELECT * FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$student = $stmt->fetch();

if(isset($_POST["submit"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $course = $_POST["course"];

    $sql = "UPDATE students SET name=?, email=?, course=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $email, $course, $id]);

    header("Location: index.php");
}
?>


<form method="post">
    Name: <input type="text" name="name" value="<?= $student['name'] ?>"><br>
    Email: <input type="email" name="email" value="<?= $student['email'] ?>"><br>
    Course: <input type="text" name="course" value="<?= $student['course'] ?>"><br>
    <button type="submit" name="submit">Update Student</button>
</form>
