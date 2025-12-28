<?php
$conn = new mysqli("localhost", "root", "", "smart_campus");

if (isset($_POST['submit'])) {
    $subject = $_POST['subject'];
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $deadline = $_POST['deadline'];

    $sql = "INSERT INTO assignments 
            (subject, title, description, deadline)
            VALUES ('$subject','$title','$desc','$deadline')";

    $conn->query($sql);

    echo "<script>alert('Assignment Posted Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Give Assignment</title>
</head>
<body>

<h2>📘 Give Assignment</h2>

<form method="POST">
    <input type="text" name="subject" placeholder="Subject" required><br>
    <input type="text" name="title" placeholder="Title" required><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <input type="date" name="deadline" required><br>
    <button name="submit">Post Assignment</button>
</form>

</body>
</html>
