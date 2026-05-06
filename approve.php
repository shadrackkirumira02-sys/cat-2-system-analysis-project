<?php
$conn = new mysqli("localhost", "root", "", "university");

$id = $_GET['id'];

$conn->query("UPDATE students SET status='Approved' WHERE id=$id");

header("Location: admin.php");
?>