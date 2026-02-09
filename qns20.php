<?php
$err = [];
$result = "";
$inputStr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate input string
    if (isset($_POST['inputStr']) && !empty(trim($_POST['inputStr']))) {
        $inputStr = trim($_POST['inputStr']);
    } else {
        $err['inputStr'] = 'Please enter a string.';
    }

    // If no errors, call function
    if (empty($err)) {
        function makeFourCopies($str) {
            if (strlen($str) < 2) {
                return $str; // return original if less than 2 chars
            }
            $front = substr($str, 0, 2); // take first 2 characters
            return str_repeat($front, 4); // repeat 4 times
        }

        $newStr = makeFourCopies($inputStr);
        $result = "New string: \"$newStr\"";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>New String from 2 Front Characters</title>
</head>
<body>

<h2>Create New String (4 copies of first 2 chars)</h2>

<form method="post">
    <label for="inputStr">Enter a String:</label>
    <input type="text" name="inputStr" id="inputStr" value="<?php echo isset($inputStr) ? $inputStr : ''; ?>" />
    <?php echo isset($err['inputStr']) ? $err['inputStr'] : ''; ?><br><br>

    <input type="submit" value="Generate">
</form>

<?php
if (!empty($result)) {
    echo "<h3>$result</h3>";
}
?>

</body>
</html>
