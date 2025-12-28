<?php
session_start();
$conn = new mysqli("localhost", "root", "", "smart_campus");

$student = $_SESSION['username'];

$result = $conn->query(
    "SELECT * FROM marks WHERE student_username='$student'"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Marks</title>
    <link rel="stylesheet" href="student.css">
</head>
<body>

<h2>📊 My Marks</h2>

<table>
<tr>
    <th>Subject</th>
    <th>Marks</th>
    <th>Total</th>
    <th>Percentage</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $percent = round(($row['marks'] / $row['total']) * 100, 2);
?>
<tr>
    <td><?= $row['subject'] ?></td>
    <td><?= $row['marks'] ?></td>
    <td><?= $row['total'] ?></td>
    <td><?= $percent ?>%</td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='4'>No marks uploaded yet</td></tr>";
}
?>

</table>

</body>
</html>
