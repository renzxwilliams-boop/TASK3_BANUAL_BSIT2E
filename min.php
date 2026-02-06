<?php
include 'db.php';

$sql = "SELECT MIN(salary) AS lowest_salary FROM employees";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo "<h3>Lowest Salary: " . number_format($row['lowest_salary'], 2) . "</h3>";
?>
