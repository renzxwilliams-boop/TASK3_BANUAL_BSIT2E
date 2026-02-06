<?php
include 'db.php';

$sql = "SELECT MAX(salary) AS highest_salary FROM employees";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo "<h3>Highest Salary: " . number_format($row['highest_salary'], 2) . "</h3>";
?>
