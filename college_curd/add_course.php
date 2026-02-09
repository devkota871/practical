<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head><title>Add Course</title></head>
<body>
<h2>Add New Course</h2>
<form method="post">
    Title: <input type="text" name="title" required><br><br>
    Duration: <input type="text" name="duration"><br><br>
    Status: <input type="text" name="status"><br><br>
    <input type="submit" name="save" value="Save">
</form>

<?php
if (isset($_POST['save'])) {
    $title = $_POST['title'];
    $duration = $_POST['duration'];
    $status = $_POST['status'];

    $sql = "INSERT INTO courses (title, duration, status) 
            VALUES ('$title', '$duration', '$status')";
    if ($conn->query($sql)) {
        echo "Course added successfully!";
        echo "<br><a href='index.php'>Back</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
</body>
</html>
