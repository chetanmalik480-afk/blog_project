<?php
$conn = new mysqli("localhost", "root", "", "blog");

$id = $_GET['id'];

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "UPDATE post SET title='$title', content='$content' WHERE id=$id";
    $conn->query($sql);

    header("Location: read.php");
}

$result = $conn->query("SELECT * FROM post WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST">
    <input type="text" name="title" value="<?php echo $row['title']; ?>"><br><br>
    <textarea name="content"><?php echo $row['content']; ?></textarea><br><br>
    <button name="update">Update</button>
</form>