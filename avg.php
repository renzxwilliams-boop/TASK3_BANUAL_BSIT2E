<?php
include 'db.php';

$sql = "SELECT AVG(salary) AS average_salary FROM employees";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo "<h3>Average Salary: " . number_format($row['average_salary'], 2) . "</h3>";
?>
