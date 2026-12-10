<?php
$conn = new mysqli("localhost", "root", "", "student_managment");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

echo "Database Connected Successfully";
?>