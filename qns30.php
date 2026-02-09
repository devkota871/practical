<!DOCTYPE html>
<html>
<head>
  <title>Upload Profile Image</title>
</head>
<body>
  <h2>Upload Profile Image</h2>

  <form action="" method="post" enctype="multipart/form-data">
    Select Image (PNG/JPEG, <500KB):<br><br>
    <input type="file" name="profileImage" required><br><br>
    <input type="submit" value="Upload">
  </form>

  <hr>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $target_dir = "uploads/";
      if (!is_dir($target_dir)) mkdir($target_dir);

      $target_file = $target_dir . basename($_FILES["profileImage"]["name"]);
      $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
      $uploadOk = 1;

      // Check if file is an image
      if (getimagesize($_FILES["profileImage"]["tmp_name"]) === false) {
          echo "File is not an image.<br>";
          $uploadOk = 0;
      }

      // Check file size (< 500KB)
      if ($_FILES["profileImage"]["size"] > 500000) {
          echo "File is too large.<br>";
          $uploadOk = 0;
      }

      // Allow only PNG & JPEG
      if ($fileType != "png" && $fileType != "jpg" && $fileType != "jpeg") {
          echo "Only PNG & JPEG files are allowed.<br>";
          $uploadOk = 0;
      }

      if ($uploadOk == 1) {
          if (move_uploaded_file($_FILES["profileImage"]["tmp_name"], $target_file)) {
              echo " File uploaded successfully!<br>";
              echo "<img src='$target_file' width='150' style='margin-top:10px;border-radius:8px;'>";
          } else {
              echo " Error uploading file.";
          }
      } else {
          echo " Upload failed.";
      }
  }
  ?>
</body>
</html>
