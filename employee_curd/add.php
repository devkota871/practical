<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Add Employee</title></head>
<body>
<h2>Add New Employee</h2>
<a href="index.php">Back to List</a><br><br>

<?php
if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $rank = $_POST['rank'];
  $status = $_POST['status'];
  $created_by = $_POST['created_by'];
  $updated_by = $_POST['updated_by'];
  $image = $_FILES['image']['name'];
  $target = "uploads/" . basename($image);

  if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
    $sql = "INSERT INTO employees (name, rank, status, image, created_by, updated_by)
            VALUES ('$name','$rank','$status','$image','$created_by','$updated_by')";
    if (mysqli_query($conn, $sql)) echo "<p style='color:green;'>Record added!</p>";
  }
}
?>

<form method="POST" enctype="multipart/form-data">
  Name: <input type="text" name="name" value="Sujata Karki" required><br><br>
  Rank: <input type="text" name="rank" value="Assistant" required><br><br>
  Status: <input type="text" name="status" value="Active" required><br><br>
  Image: <input type="file" name="image" required><br><br>
  Created By: <input type="text" name="created_by" value="Admin" required><br><br>
  Updated By: <input type="text" name="updated_by" value="Admin" required><br><br>
  <input type="submit" name="submit" value="Add Employee">
</form>
</body>
</html>
