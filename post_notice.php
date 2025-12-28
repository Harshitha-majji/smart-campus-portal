<?php
session_start();
$conn = new mysqli("localhost", "root", "", "smart_campus");

if (isset($_POST['post'])) {
    $title = $_POST['title'];
    $message = $_POST['message'];
    $teacher = $_SESSION['username'];

    $sql = "INSERT INTO notices (title, message, posted_by)
            VALUES ('$title', '$message', '$teacher')";

    $conn->query($sql);

    echo "<script>alert('Notice Posted Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Post Notice</title>
    <link rel="stylesheet" href="teacher.css">
</head>
<body>

<h2>📢 Post Notice</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Notice Title" required>
    <textarea name="message" placeholder="Notice Message" required></textarea>
    <button name="post">Post Notice</button>
</form>

</body>
</html>
