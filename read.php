<?php
$conn = mysqli_connect("localhost", "root", "", "blog");

$sql = "SELECT * FROM post";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
    echo "ID: " . $row['id'] . "<br>";
    echo "Title: " . $row['title'] . "<br>";
    echo "Content: " . $row['content'] . "<br>";
    echo "Date: " . $row['created_at'] . "<br><br>";
}
?>