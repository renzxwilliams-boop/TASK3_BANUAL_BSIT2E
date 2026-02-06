<?php
include 'db.php';

$sql = "SELECT COUNT(*) AS total FROM employees";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo "<h3>Total Employees: " . $row['total'] . "</h3>";
?>
