<?php
// Variables of various types
$intVar = 50;
$floatVar = 3.14;
$stringVar = "PHP";
$boolVar = false;
$arrayVar = array(1, 2, 3);

echo "<h3>Type Checking:</h3>";
echo "Is \$intVar an integer? " . (is_int($intVar) ? "Yes" : "No") . "<br>";
echo "Is \$floatVar a float? " . (is_float($floatVar) ? "Yes" : "No") . "<br>";
echo "Is \$stringVar a string? " . (is_string($stringVar) ? "Yes" : "No") . "<br>";
echo "Is \$boolVar a boolean? " . (is_bool($boolVar) ? "Yes" : "No") . "<br>";
echo "Is \$arrayVar an array? " . (is_array($arrayVar) ? "Yes" : "No") . "<br>";
?>