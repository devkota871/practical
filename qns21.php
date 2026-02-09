<?php
$err = [];
$result = "";
$inputStr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate input string
    if (isset($_POST['inputStr']) && !empty(trim($_POST['inputStr']))) {
        $inputStr = trim($_POST['inputStr']);
    } else {
        $err['inputStr'] = 'Please enter a string (length 1 or more).';
    }

    // If no errors, call function
    if (empty($err)) {
        function addLastCharFrontBack($str) {
            $lastChar = substr($str, -1); // get last character
            return $lastChar . $str . $lastChar;
        }

        $newStr = addLastCharFrontBack($inputStr);
        $result = "New string: \"$newStr\"";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Last Char to Front and Back</title>
</head>
<body>

<h2>Create New String (Last Char at Front & Back)</h2>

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
