<?php
// a. Single and double quotes
$car1 = 'Toyota Corolla';
$car2 = "Ford Mustang";

echo $car1 . "<br>";
echo $car2 . "<br>";

echo "<hr>";

// b. Concatenation
$model = "Tesla Model 3";
$price = 45000;
echo "Car: " . $model . " Price: $" . $price . "<br>";

echo "<hr>";

// c. strpos()
$text = "This car is very fast";
$pos = strpos($text, "fast");

echo "Position of 'fast': " . $pos . "<br>";

echo "<hr>";

// d. str_replace()
$newText = str_replace("fast", "powerful", $text);
echo $newText . "<br>";

echo "<hr>";

// e. String functions
$str = "  BMW X5  ";

echo "Length: " . strlen($str) . "<br>";
echo "Lowercase: " . strtolower($str) . "<br>";
echo "Uppercase: " . strtoupper($str) . "<br>";
echo "Trimmed: " . trim($str) . "<br>";
echo "Substring: " . substr($str, 2, 5) . "<br>";
?>