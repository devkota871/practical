<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $target_dir = "uploads/";
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . basename($_FILES["cv_file"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check file size
    if ($_FILES["cv_file"]["size"] > 1024000) {
        echo "<p style='color:red;'> File too large. Must be less than 1 MB.</p>";
        $uploadOk = 0;
    }

    // Allow only PDF, DOC, DOCX
    if ($fileType != "pdf" && $fileType != "doc" && $fileType != "docx") {
        echo "<p style='color:red;'> Only PDF, DOC, and DOCX files are allowed.</p>";
        $uploadOk = 0;
    }

    // Upload if valid
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["cv_file"]["tmp_name"], $target_file)) {
            echo "<p style='color:green;'> File '". htmlspecialchars(basename($_FILES["cv_file"]["name"])) . "' uploaded successfully.</p>";
        } else {
            echo "<p style='color:red;'> Error uploading file.</p>";
        }
    } else {
        echo "<p style='color:orange;'> Upload failed.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload CV</title>
</head>
<body>
    <h2>Upload Your CV</h2>
    <form action="" method="post" enctype="multipart/form-data">
        Select CV (PDF/DOC/DOCX, Max 1MB):<br><br>
        <input type="file" name="cv_file" required><br><br>
        <input type="submit" value="Upload CV">
    </form>
</body>
</html>
