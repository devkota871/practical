<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Employee Records</title>
</head>
<body>
  <h2>Employee Records</h2>
  <a href="add.php">+ Add New</a><br><br>

  <table border="1" cellpadding="8">
    <tr>
      <th>ID</th><th>Name</th><th>Rank</th><th>Status</th><th>Image</th>
      <th>Created By</th><th>Updated By</th><th>Created At</th><th>Updated At</th><th>Action</th>
    </tr>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM employees ORDER BY id DESC");
    if (mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
          <td>{$row['id']}</td>
          <td>{$row['name']}</td>
          <td>{$row['rank']}</td>
          <td>{$row['status']}</td>
          <td><img src='uploads/{$row['image']}' width='50'></td>
          <td>{$row['created_by']}</td>
          <td>{$row['updated_by']}</td>
          <td>{$row['created_at']}</td>
          <td>{$row['updated_at']}</td>
          <td>
            <a href='edit.php?id={$row['id']}'>Edit</a> |
            <a href='delete.php?id={$row['id']}' onclick=\"return confirm('Delete this record?');\">Delete</a>
          </td>
        </tr>";
      }
    } else {
      echo "<tr><td colspan='10'>No records found</td></tr>";
    }
    ?>
  </table>
</body>
</html>
