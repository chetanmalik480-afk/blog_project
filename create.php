<?php
$conn = mysqli_connect("localhost", "root", "", "blog");

$title = "My First PHP Post";
$content = "This is coming from PHP";

$sql = "INSERT INTO post (title, content) VALUES ('$title', '$content')";
mysqli_query($conn, $sql);

echo "Data inserted!";
?>