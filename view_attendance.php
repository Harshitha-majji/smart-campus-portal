<?php
$conn = new mysqli("localhost", "root", "", "smart_campus");
$result = $conn->query("SELECT * FROM attendance ORDER BY attendance_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Attendance</title>
    <link rel="stylesheet" href="attendance.css">
</head>
<body>

<h2>📊 Attendance Records</h2>

<table>
<tr>
    <th>Student</th>
    <th>Subject</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['student_username'] ?></td>
    <td><?= $row['subject'] ?></td>
    <td><?= $row['status'] ?></td>
    <td><?= $row['attendance_date'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
