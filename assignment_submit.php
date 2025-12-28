<?php
session_start();
$conn = new mysqli("localhost", "root", "", "smart_campus");

if (isset($_POST['submit'])) {
    $student = $_SESSION['username'];
    $subject = $_POST['subject'];

    $file = $_FILES['assignment']['name'];
    $tmp = $_FILES['assignment']['tmp_name'];

    $path = "uploads/" . $file;

    move_uploaded_file($tmp, $path);

    $sql = "INSERT INTO assignments 
            (student_username, subject, file_name) 
            VALUES ('$student', '$subject', '$file')";

    $conn->query($sql);

    echo "<script>alert('Assignment Submitted Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Assignment</title>
    <link rel="stylesheet" href="assignment.css">
</head>
<body>

<h2>📤 Submit Assignment</h2>

<form method="POST" enctype="multipart/form-data">
    <label>Subject</label>
    <input type="text" name="subject" required>

    <label>Select File</label>
    <input type="file" name="assignment" required>

    <button type="submit" name="submit">Upload</button>
</form>

</body>
</html>
