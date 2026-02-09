<?php include('db.php');
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM courses WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Edit Course</title></head>
<body>
<h2>Edit Course</h2>
<form method="post">
    Title: <input type="text" name="title" value="<?= $row['title'] ?>"><br><br>
    Duration: <input type="text" name="duration" value="<?= $row['duration'] ?>"><br><br>
    Status: <input type="text" name="status" value="<?= $row['status'] ?>"><br><br>
    <input type="submit" name="update" value="Update">
</form>

<?php
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $duration = $_POST['duration'];
    $status = $_POST['status'];
    $conn->query("UPDATE courses SET title='$title', duration='$duration', status='$status' WHERE id=$id");
    echo "Updated successfully! <a href='index.php'>Back</a>";
}
?>
</body>
</html>
