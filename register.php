<?php
// Database configuration
$host = "localhost";
$dbname = "user_db";
$dbuser = "root";  // change if needed
$dbpass = "";      // change if needed

// Create connection
$conn = new mysqli($host, $dbuser, $dbpass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$usernameErr = $emailErr = $dobErr = $phoneErr = "";
$successMsg = "";

// Predefined data
$default_username = "bibek devkota";
$default_email = "bibekdevkota123@gmail.com";
$default_dob = "2001-05-29";
$default_phone = "9860378291";

// Set form values
$username = $default_username;
$email = $default_email;
$dob = $default_dob;
$phone = $default_phone;

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $dob = trim($_POST['dob']);
    $phone = trim($_POST['phone']);

    $isValid = true;

    // Username validation (minimum 8 characters)
    if (strlen($username) < 8) {
        $usernameErr = "Username must be at least 8 characters long.";
        $isValid = false;
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format.";
        $isValid = false;
    }

    // DOB validation
    $dobDate = DateTime::createFromFormat('Y-m-d', $dob);
    if (!$dobDate || $dobDate->format('Y-m-d') !== $dob) {
        $dobErr = "Invalid date format. Use YYYY-MM-DD.";
        $isValid = false;
    }

    // Phone validation (10 digits)
    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $phoneErr = "Phone number must be 10 digits.";
        $isValid = false;
    }

    // Check for duplicate email
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();
    if ($checkStmt->num_rows > 0) {
        $emailErr = "Email already registered.";
        $isValid = false;
    }
    $checkStmt->close();

    // Insert into database if valid
    if ($isValid) {
        $stmt = $conn->prepare("INSERT INTO users (username, email, dob, phone) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $dob, $phone);

        if ($stmt->execute()) {
            $successMsg = "User registered successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Fetch all users
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>
<h2>User Registration Form</h2>

<form method="post" action="">
    Username: <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>">
    <span style="color:red;"><?php echo $usernameErr; ?></span>
    <br><br>

    Email: <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
    <span style="color:red;"><?php echo $emailErr; ?></span>
    <br><br>

    Date of Birth: <input type="date" name="dob" value="<?php echo htmlspecialchars($dob); ?>">
    <span style="color:red;"><?php echo $dobErr; ?></span>
    <br><br>

    Phone: <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
    <span style="color:red;"><?php echo $phoneErr; ?></span>
    <br><br>

    <input type="submit" value="Register">
</form>

<?php
if ($successMsg) {
    echo "<h3 style='color:green;'>$successMsg</h3>";
}
?>

<h2>Registered Users</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>DOB</th>
        <th>Phone</th>
        <th>Registered At</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>". $row['id'] ."</td>
                    <td>". htmlspecialchars($row['username']) ."</td>
                    <td>". htmlspecialchars($row['email']) ."</td>
                    <td>". $row['dob'] ."</td>
                    <td>". $row['phone'] ."</td>
                    <td>". $row['created_at'] ."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No users registered yet.</td></tr>";
    }
    ?>
</table>

</body>
</html>
<?php $conn->close(); ?>
