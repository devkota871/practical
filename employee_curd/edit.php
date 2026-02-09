<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Edit Employee</title></head>
<body>
<h2>Edit Employee</h2>
<a href="index.php">Back to List</a><br><br>

<?php
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM employees WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
  $name = $_POST['name'];
  $rank = $_POST['rank'];
  $status = $_POST['status'];
  $updated_by = $_POST['updated_by'];

  if (!empty($_FILES['image']['name'])) {
    $image = $_FILES['image']['name'];
    $target = "uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
    $sql = "UPDATE employees SET name='$name', rank='$rank', status='$status',
            updated_by='$updated_by', image='$image' WHERE id=$id";
  } else {
    $sql = "UPDATE employees SET name='$name', rank='$rank', status='$status',
            updated_by='$updated_by' WHERE id=$id";
  }

  if (mysqli_query($conn, $sql)) {
    echo "<p style='color:green;'>Record updated!</p>";
    $result = mysqli_query($conn, "SELECT * FROM employees WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
  }
}
?>

<form method="POST" enctype="multipart/form-data">
  Name: <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
  Rank: <input type="text" name="rank" value="<?php echo $row['rank']; ?>" required><br><br>
  Status: <input type="text" name="status" value="<?php echo $row['status']; ?>" required><br><br>
  Current Image: <img src="uploads/<?php echo $row['image']; ?>" width="60"><br><br>
  New Image: <input type="file" name="image"><br><br>
  Updated By: <input type="text" name="updated_by" value="Admin" required><br><br>
  <input type="submit" name="update" value="Update Employee">
</form>
</body>
</html>
