<!DOCTYPE html>
<html>
<head>
    <title>Mark Sheet Generator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        .container {
            max-width: 700px;
            margin: auto;
            border: 2px solid #333;
            padding: 20px;
            border-radius: 10px;
        }
        h2, h3 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }
        .info {
            margin-top: 10px;
            line-height: 1.6;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
        }
        input, select {
            padding: 5px;
            margin: 5px;
        }
        .btn {
            background-color: #0078D7;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #005fa3;
        }
    </style>
</head>
<body>

<div class="container">
<?php
if (!isset($_POST['submit'])) {
?>
    <h2>Enter Student Details</h2>
    <form method="post" action="">
        <label>Full Name:</label><br>
        <input type="text" name="name" required><br>
        <label>Date of Birth:</label><br>
        <input type="date" name="dob" required><br>
        <label>Symbol No:</label><br>
        <input type="text" name="symbol" required><br>
        <label>School Name:</label><br>
        <input type="text" name="school" required><br><br>

        <h3>Enter Subjects and Grades</h3>
        <?php
        $subjects = ["English", "Nepali", "Mathematics", "Science", "Social Studies", "Health, Population & Env. Edu", "Additional Mathematics", "Education"];
        foreach ($subjects as $sub) {
            echo "<label>$sub:</label> ";
            echo "<select name='grades[]' required>
                    <option value='A+'>A+</option>
                    <option value='A'>A</option>
                    <option value='B+'>B+</option>
                    <option value='B'>B</option>
                    <option value='C+'>C+</option>
                    <option value='C'>C</option>
                    <option value='D+'>D+</option>
                    <option value='D'>D</option>
                    <option value='E'>E</option>
                  </select><br>";
        }
        ?>
        <br>
        <input type="submit" name="submit" value="Generate Marksheet" class="btn">
    </form>
<?php
} else {
    // Function to convert grade to grade point
    function gradeToPoint($grade) {
        switch ($grade) {
            case "A+": return 4.0;
            case "A": return 3.6;
            case "B+": return 3.2;
            case "B": return 2.8;
            case "C+": return 2.4;
            case "C": return 2.0;
            case "D+": return 1.6;
            case "D": return 1.2;
            default: return 0.8;
        }
    }

    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $symbol = $_POST['symbol'];
    $school = $_POST['school'];
    $grades = $_POST['grades'];

    $subjects = ["English", "Nepali", "Mathematics", "Science", "Social Studies", "Health, Population & Env. Edu", "Additional Mathematics", "Education"];

    $total_points = 0;
    $count = count($subjects);

    echo "<h2>Government of Nepal<br>National Examination Board</h2>";
    echo "<h3>SECONDARY EDUCATION EXAMINATION, GRADE - 10</h3>";
    echo "<h3>GRADE SHEET</h3>";

    echo "<div class='info'>
            <b>Student Name:</b> $name <br>
            <b>Date of Birth:</b> $dob <br>
            <b>Symbol No:</b> $symbol <br>
            <b>School:</b> $school
          </div>";

    echo "<table>
            <tr>
                <th>SN</th>
                <th>Subject</th>
                <th>Final Grade</th>
                <th>Grade Point</th>
            </tr>";

    for ($i = 0; $i < $count; $i++) {
        $gp = gradeToPoint($grades[$i]);
        $total_points += $gp;
        echo "<tr>
                <td>" . ($i + 1) . "</td>
                <td>{$subjects[$i]}</td>
                <td>{$grades[$i]}</td>
                <td>$gp</td>
              </tr>";
    }

    $gpa = round($total_points / $count, 2);

    echo "</table>";
    echo "<h3>Grade Point Average (GPA): $gpa</h3>";

    echo "<div class='footer'>
            <p><b>Checked By:</b> NEB, Sanothimi, Bhaktapur, Nepal</p>
            <p><b>Date of Issue:</b> " . date("d-M-Y") . "</p>
          </div>";
}
?>
</div>

</body>
</html>
