<?php
session_start();

if (!isset($_SESSION['branch'])) {
    die("Branch session not set. Please login again.");
}

$branch = $_SESSION['branch'];
echo "Logged in branch: " . $branch;  // DEBUG LINE
?>

<?php
session_start();
$branch = $_SESSION['branch'];

$conn = new mysqli("localhost","root","","smart_campus");

$sql = "SELECT * FROM exam_timetable WHERE branch='$branch'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exam Timetable</title>
    <link rel="stylesheet" href="schedule.css">
</head>
<body>

<h2>Exam Timetable - <?php echo $branch; ?></h2>

<table>
<tr>
    <th>Subject</th>
    <th>Date</th>
    <th>Time</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['subject']; ?></td>
    <td><?php echo $row['exam_date']; ?></td>
    <td><?php echo $row['exam_time']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
