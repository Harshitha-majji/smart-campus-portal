<?php
$conn = new mysqli("localhost", "root", "", "smart_campus");

if (isset($_POST['submit'])) {
    $student = $_POST['student'];
    $subject = $_POST['subject'];
    $status = $_POST['status'];

    $sql = "INSERT INTO attendance (student_username, subject, status)
            VALUES ('$student', '$subject', '$status')";

    $conn->query($sql);

    echo "<script>alert('Attendance Marked Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="attendance.css">
</head>
<body>

<h2>📝 Mark Attendance</h2>

<form method="POST">
    <label>Student Username</label>
    <input type="text" name="student" required>

    <label>Subject</label>
    <input type="text" name="subject" required>

    <label>Status</label>
    <select name="status">
        <option value="Present">Present</option>
        <option value="Absent">Absent</option>
    </select>

    <button type="submit" name="submit">Submit Attendance</button>
</form>

</body>
</html>
