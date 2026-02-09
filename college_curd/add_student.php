<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head><title>Add Student</title></head>
<body>
<h2>Add New Student</h2>
<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Course:
    <select name="course_id">
        <?php
        $courses = $conn->query("SELECT * FROM courses");
        while ($c = $courses->fetch_assoc()) {
            echo "<option value='{$c['id']}'>{$c['title']}</option>";
        }
        ?>
    </select><br><br>
    Fee: <input type="number" name="fee"><br><br>
    Roll No: <input type="text" name="rollno"><br><br>
    Phone: <input type="text" name="phone"><br><br>
    Address: <input type="text" name="address"><br><br>
    DOB: <input type="date" name="dob"><br><br>
    Status: <input type="text" name="status"><br><br>
    <input type="submit" name="save" value="Save">
</form>

<?php
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $course_id = $_POST['course_id'];
    $fee = $_POST['fee'];
    $rollno = $_POST['rollno'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $dob = $_POST['dob'];
    $status = $_POST['status'];

    $sql = "INSERT INTO students (name, course_id, fee, rollno, phone, address, dob, status)
            VALUES ('$name', '$course_id', '$fee', '$rollno', '$phone', '$address', '$dob', '$status')";
    if ($conn->query($sql)) {
        echo "Student added successfully! <a href='index.php'>Back</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
</body>
</html>
