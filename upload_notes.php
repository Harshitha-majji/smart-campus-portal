<?php
$conn = new mysqli("localhost", "root", "", "smart_campus");

if (isset($_POST['upload'])) {
    $subject = $_POST['subject'];
    $title = $_POST['title'];

    $file = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$file);

    $sql = "INSERT INTO notes (subject, title, file_name)
            VALUES ('$subject','$title','$file')";

    $conn->query($sql);

    echo "<script>alert('Notes Uploaded Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Notes</title>
    <link rel="stylesheet" href="teacher.css">
</head>
<body>

<h2>📚 Upload Notes</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="subject" placeholder="Subject" required>
    <input type="text" name="title" placeholder="Notes Title" required>
    <input type="file" name="file" required>
    <button name="upload">Upload Notes</button>
</form>

</body>
</html>
