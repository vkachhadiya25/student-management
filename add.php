
<?php
include 'db.php';

if(isset($_POST['submit'])) {

$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];
$age = $_POST['age'];

$stmt = $conn->prepare(
"INSERT INTO students(name,email,course,age) VALUES(?,?,?,?)"
);
$stmt->bind_param("sssi",$name,$email,$course,$age);

if($stmt->execute()) {
    echo "Student Added Successfully";
}
}
?>

<h2>Add Student</h2>

<form method="POST">
Name: <input type="text" name="name" required><br><br>

Email: <input type="email" name="email" required><br><br>

Course: <input type="text" name="course"><br><br>

Age: <input type="number" name="age"><br><br>

<button name="submit">Add Student</button>
</form>

<a href="index.php">Home</a>
