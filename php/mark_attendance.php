<?php
include "db_connect.php";

$name = $_POST['student_name'];
$status = $_POST['status'];

$sql = "INSERT INTO attendance (student_name, status) VALUES ('$name', '$status')";
$conn->query($sql);

header("Location: ../success.html");
exit;
?>
