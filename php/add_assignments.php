<?php
include "db_connect.php";

$title = $_POST['title'];
$desc  = $_POST['description'];
$due   = $_POST['due_date'];

$sql = "INSERT INTO assignments (title, description, due_date) 
        VALUES ('$title', '$desc', '$due')";

$conn->query($sql);
header("Location: ../success.html");
exit;
?>
