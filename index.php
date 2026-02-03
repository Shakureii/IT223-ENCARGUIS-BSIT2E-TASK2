<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "EPE_DB";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$countSQL = "SELECT COUNT(*) AS total_students FROM students";
$avgSQL   = "SELECT AVG(grade) AS avg_grade FROM students";
$maxSQL   = "SELECT MAX(grade) AS max_grade FROM students";
$minSQL   = "SELECT MIN(grade) AS min_grade FROM students";

$count = mysqli_fetch_assoc(mysqli_query($conn, $countSQL));
$avg   = mysqli_fetch_assoc(mysqli_query($conn, $avgSQL));
$max   = mysqli_fetch_assoc(mysqli_query($conn, $maxSQL));
$min   = mysqli_fetch_assoc(mysqli_query($conn, $minSQL));

$studentsSQL = "SELECT name, age, course, grade FROM students";
$studentsResult = mysqli_query($conn, $studentsSQL);
?>

<!DOCTYPE html>
<html>
<head>
    <title>IT223 BSIT 2E</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        h2, h3 {
            margin-top: 30px;
        }
        code {
            color: darkblue;
        }
    </style>
</head>
<body>

<br>
<br>
<br>

<table>
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Course</th>
        <th>Grade</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($studentsResult)) { ?>
    <tr>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['age']; ?></td>
        <td><?php echo $row['course']; ?></td>
        <td><?php echo $row['grade']; ?></td>
    </tr>
    <?php } ?>
</table>

<h3>MYSQL Functions</h3>

<table>
    <tr>
        <th>SQL Function</th>
        <th>Description</th>
        <th>Example Code</th>
        <th>Actual Output</th>
    </tr>

    <tr>
        <td>COUNT</td>
        <td>Total number of students</td>
        <td><code>SELECT COUNT(*) FROM students;</code></td>
        <td><?php echo $count['total_students']; ?></td>
    </tr>

    <tr>
        <td>AVG</td>
        <td>Average grade of students</td>
        <td><code>SELECT AVG(grade) FROM students;</code></td>
        <td><?php echo round($avg['avg_grade'], 2); ?></td>
    </tr>

    <tr>
        <td>MAX</td>
        <td>Highest grade</td>
        <td><code>SELECT MAX(grade) FROM students;</code></td>
        <td><?php echo $max['max_grade']; ?></td>
    </tr>

    <tr>
        <td>MIN</td>
        <td>Lowest grade</td>
        <td><code>SELECT MIN(grade) FROM students;</code></td>
        <td><?php echo $min['min_grade']; ?></td>
    </tr>

</table>

</body>
</html>

<?php
mysqli_close($conn);
?>
