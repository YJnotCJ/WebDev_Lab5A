<!DOCTYPE html>
<html>
<head>
    <title>Lab 5a Q1</title>
</head>
<body>
<?php
$name = "Ali Ahmad";
$matric = "CI260001";
$programme = "BIT";
$year = 2;
?>
<table border="1">
    <tr><td>Name</td><td><?= htmlspecialchars($name) ?></td></tr>
    <tr><td>Matric</td><td><?= htmlspecialchars($matric) ?></td></tr>
    <tr><td>Programme</td><td><?= htmlspecialchars($programme) ?></td></tr>
    <tr><td>Year of Study</td><td><?= htmlspecialchars($year) ?></td></tr>
</table>
</body>
</html>
