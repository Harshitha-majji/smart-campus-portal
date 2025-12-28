<?php
session_start();
$conn = new mysqli("localhost", "root", "", "smart_campus");

$student = $_SESSION['username'];

$sql = "
SELECT 
    subject,
    COUNT(*) AS total_classes,
    SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) AS present_count
FROM attendance
WHERE student_username = '$student'
GROUP BY subject
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Attendance</title>
    <link rel="stylesheet" href="attendance.css">
</head>
<body>

<h2>📊 My Attendance</h2>

<table>
<tr>
    <th>Subject</th>
    <th>Total Classes</th>
    <th>Present</th>
    <th>Attendance %</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

        $percentage = round(
            ($row['present_count'] / $row['total_classes']) * 100,
            2
        );
?>
<tr>
    <td><?= $row['subject'] ?></td>
    <td><?= $row['total_classes'] ?></td>
    <td><?= $row['present_count'] ?></td>
    <td><?= $percentage ?>%</td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='4'>No attendance data found</td></tr>";
}
?>

</table>

</body>
</html>
