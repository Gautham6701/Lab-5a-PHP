<!DOCTYPE html>
<html lang="en">
<head>
<title>Lab 5a Q1</title>
</head>
<body>

<?php
// Define the variables for your details
$name = "GAUTHAM";
$matric = "DI230021";
$course = "BIS";
$year = "3";
$address = "IPOH";
?>

<table border="1" style="border-collapse: collapse;">
    <tr>
        <td>Name</td>
        <td><?php echo $name; ?></td>
    </tr>
    <tr>
        <td>Matric number</td>
        <td><?php echo $matric; ?></td>
    </tr>
    <tr>
        <td>Course</td>
        <td><?php echo $course; ?></td>
    </tr>
    <tr>
        <td>Year of study</td>
        <td><?php echo $year; ?></td>
    </tr>
    <tr>
        <td>Address</td>
        <td><?php echo $address; ?></td>
    </tr>
</table>

</body>
</html>