<?php
$conn = new mysqli("localhost", "root", "", "blog");

$id = $_GET['id'];

$sql = "DELETE FROM post WHERE id=$id";
$conn->query($sql);

header("Location: read.php");
?>