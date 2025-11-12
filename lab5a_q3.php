<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q3</title>
</head>
<body>

<?php
// Write a PHP function named calculateArea to calculate the area of a rectangle [cite: 34]
function calculateArea($width, $height) {
    // The function should receive two parameters and return the area [cite: 35]
    return $width * $height; 
}

// 1. Choose values of your choice
$w = 8; // Example Width
$h = 5; // Example Height

// 2. Call the function with any value of your choice [cite: 36]
$areaResult = calculateArea($w, $h);

// 3. Display the result, matching the output sample [cite: 36, 37]
echo "<h2>The area of a rectangle with a width of $w and $h is $areaResult</h2>";
?>

</body>
</html>