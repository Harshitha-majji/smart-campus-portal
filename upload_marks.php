<?php
$conn = new mysqli("localhost", "root", "", "smart_campus");

if (isset($_POST['submit'])) {
    $student = $_POST['student'];
    $subject = $_POST['subject'];
    $marks = $_POST['marks'];
    $total = $_POST['total'];

    $sql = "INSERT INTO marks 
            (student_username, subject, marks, total)
            VALUES ('$student','$subject','$marks','$total')";

    $conn->query($sql);

    echo "<script>alert('Marks Uploaded Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Marks</title>
    <link rel="stylesheet" href="teacher.css">
</head>
<body>

<h2>📝 Upload Marks</h2>

<form method="POST">
    <input type="text" name="student" placeholder="Student Username" required>
    <input type="text" name="subject" placeholder="Subject" required>
    <input type="number" name="marks" placeholder="Marks" required>
    <input type="number" name="total" placeholder="Total Marks" required>
    <button name="submit">Submit Marks</button>
</form>

</body>
</html>
