<?php include('db.php');
$id = $_GET['id'];
$student = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Edit Student</title></head>
<body>
<h2>Edit Student</h2>
<form method="post">
    Name: <input type="text" name="name" value="<?= $student['name'] ?>"><br><br>
    Course:
    <select name="course_id">
        <?php
        $courses = $conn->query("SELECT * FROM courses");
        while ($c = $courses->fetch_assoc()) {
            $selected = ($c['id'] == $student['course_id']) ? "selected" : "";
            echo "<option value='{$c['id']}' $selected>{$c['title']}</option>";
        }
        ?>
    </select><br><br>
    Fee: <input type="number" name="fee" value="<?= $student['fee'] ?>"><br><br>
    Roll No: <input type="text" name="rollno" value="<?= $student['rollno'] ?>"><br><br>
    Phone: <input type="text" name="phone" value="<?= $student['phone'] ?>"><br><br>
    Address: <input type="text" name="address" value="<?= $student['address'] ?>"><br><br>
    DOB: <input type="date" name="dob" value="<?= $student['dob'] ?>"><br><br>
    Status: <input type="text" name="status" value="<?= $student['status'] ?>"><br><br>
    <input type="submit" name="update" value="Update">
</form>

<?php
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $course_id = $_POST['course_id'];
    $fee = $_POST['fee'];
    $rollno = $_POST['rollno'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $dob = $_POST['dob'];
    $status = $_POST['status'];

    $sql = "UPDATE students SET 
            name='$name', course_id='$course_id', fee='$fee', rollno='$rollno', 
            phone='$phone', address='$address', dob='$dob', status='$status'
            WHERE id=$id";
    if ($conn->query($sql)) {
        echo "Updated successfully! <a href='index.php'>Back</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
</body>
</html>
