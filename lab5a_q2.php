<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q2</title>
</head>
<body>
<?php
// Define the associative array
$students = [
    [
        'name' => 'Alice',
        'program' => 'BIP',
        'age' => 21
    ],
    [
        'name' => 'Bob',
        'program' => 'BIS',
        'age' => 20
    ],
    [
        'name' => 'Raju',
        'program' => 'BIT',
        'age' => 22
    ]
];
?>

<table border="1" style="border-collapse: collapse;">
    <tr>
        <th>Name</th>
        <th>Program</th>
        <th>Age</th>
    </tr>

    <?php
    // Use foreach loop to display the content of $students
    foreach ($students as $student) {
        // Start a new table row for each student
        echo "<tr>";
        
        // Output the data for each column
        echo "<td>" . $student['name'] . "</td>";
        echo "<td>" . $student['program'] . "</td>";
        echo "<td>" . $student['age'] . "</td>";
        
        // Close the table row
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>