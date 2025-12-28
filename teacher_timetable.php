<?php
session_start();
$conn = new mysqli("localhost", "root", "", "smart_campus");

$teacher = $_SESSION['username'];

$sql = "SELECT * FROM teacher_timetable 
        WHERE teacher_username='$teacher'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Timetable</title>
    <link rel="stylesheet" href="teacher.css">
</head>
<body>

<h2>📅 My Timetable</h2>

<table>
<tr>
    <th>Day</th>
    <th>Subject</th>
    <th>Time</th>
    <th>Class</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['day'] ?></td>
    <td><?= $row['subject'] ?></td>
    <td><?= $row['time_slot'] ?></td>
    <td><?= $row['class'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
