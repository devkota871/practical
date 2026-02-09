<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>College Management - CRUD</title>
</head>
<body>
<h2>Courses</h2>
<a href="add_course.php">Add New Course</a>
<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Duration</th>
    <th>Status</th>
    <th>Action</th>
</tr>
<?php
$result = $conn->query("SELECT * FROM courses");
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['title']}</td>
            <td>{$row['duration']}</td>
            <td>{$row['status']}</td>
            <td>
                <a href='edit_course.php?id={$row['id']}'>Edit</a> |
                <a href='delete_course.php?id={$row['id']}'>Delete</a>
            </td>
          </tr>";
}
?>
</table>

<h2>Students</h2>
<a href="add_student.php">Add New Student</a>
<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Course</th>
    <th>Fee</th>
    <th>Roll No</th>
    <th>Phone</th>
    <th>Status</th>
    <th>Action</th>
</tr>
<?php
$sql = "SELECT students.*, courses.title AS course_name FROM students
        LEFT JOIN courses ON students.course_id = courses.id";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['course_name']}</td>
            <td>{$row['fee']}</td>
            <td>{$row['rollno']}</td>
            <td>{$row['phone']}</td>
            <td>{$row['status']}</td>
            <td>
                <a href='edit_student.php?id={$row['id']}'>Edit</a> |
                <a href='delete_student.php?id={$row['id']}'>Delete</a>
            </td>
          </tr>";
}
?>
</table>
</body>
</html>
