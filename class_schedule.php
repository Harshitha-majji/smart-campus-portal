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

$sql = "SELECT * FROM class_schedule WHERE branch='$branch'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Class Schedule</title>
    <link rel="stylesheet" href="schedule.css">
</head>
<body>

<h2>Class Schedule - <?php echo $branch; ?></h2>

<table>
<tr>
    <th>Day</th>
    <th>Subject</th>
    <th>Time</th>
    <th>Faculty</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['day']; ?></td>
    <td><?php echo $row['subject']; ?></td>
    <td><?php echo $row['time_slot']; ?></td>
    <td><?php echo $row['faculty']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
