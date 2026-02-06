<!DOCTYPE html>
<html>
<head>
    <title>SQL Functions Demo</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 10px; text-align: left; }
        th { background: #f2f2f2; }
        code { color: #c7254e; }
    </style>
</head>
<body>

<h2>SQL Functions Demonstration</h2>

<table>
    <tr>
        <th>SQL Function</th>
        <th>Description</th>
        <th>Selections</th>
        <th>Options</th>
    </tr>

    <tr>
        <td>COUNT</td>
        <td>Counts number of employees</td>
        <td><code>SELECT COUNT(*) FROM employees;</code></td>
        <td><a href="count.php">View Output</a></td>
    </tr>

    <tr>
        <td>AVG</td>
        <td>Calculates average salary</td>
        <td><code>SELECT AVG(salary) FROM employees;</code></td>
        <td><a href="avg.php">View Output</a></td>
    </tr>

    <tr>
        <td>MAX</td>
        <td>Finds highest salary</td>
        <td><code>SELECT MAX(salary) FROM employees;</code></td>
        <td><a href="max.php">View Output</a></td>
    </tr>

    <tr>
        <td>MIN</td>
        <td>Finds lowest salary</td>
        <td><code>SELECT MIN(salary) FROM employees;</code></td>
        <td><a href="min.php">View Output</a></td>
    </tr>

    <tr>
        <td>YEAR</td>
        <td>Extracts year from hire date</td>
        <td><code>SELECT name, YEAR(hire_date) FROM employees;</code></td>
        <td><a href="year.php">View Output</a></td>
    </tr>

</table>

</body>
</html>
