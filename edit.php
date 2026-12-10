
<?php
include 'db.php';

$id = intval($_GET['id']);

if(isset($_POST['update'])) {

$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];
$age = $_POST['age'];

$stmt = $conn->prepare(
"UPDATE students SET name=?,email=?,course=?,age=? WHERE id=?"
);

$stmt->bind_param("sssii",$name,$email,$course,$age,$id);
$stmt->execute();

header("Location: view.php");
exit;
}

$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if(!$row) {
    exit("Student not found");
}
?>

<h2>Edit Student</h2>

<form method="POST">

Name:
<input name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required><br><br>

Email:
<input name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required><br><br>

Course:
<input name="course" value="<?php echo htmlspecialchars($row['course']); ?>"><br><br>

Age:
<input type="number" name="age" value="<?php echo $row['age']; ?>"><br><br>

<button name="update">Update Student</button>

</form>
