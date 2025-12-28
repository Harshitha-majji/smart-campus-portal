<?php
session_start();
$conn = new mysqli("localhost", "root", "", "smart_campus");

if (!$conn) {
    die("Database connection failed");
}

if (!isset($_FILES['file'])) {
    die("File not received");
}

$assignment_id = $_POST['assignment_id'];
$student = $_SESSION['username'];

$file_name = $_FILES['file']['name'];
$tmp_name = $_FILES['file']['tmp_name'];

$folder = "uploads/";

if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

$target = $folder . basename($file_name);

if (move_uploaded_file($tmp_name, $target)) {

    $sql = "INSERT INTO assignment_submissions 
            (assignment_id, student_username, file_name)
            VALUES ('$assignment_id', '$student', '$file_name')";

    if ($conn->query($sql)) {
        echo "<script>
            alert('Assignment submitted successfully!');
            window.location.href='student_assignments.php';
        </script>";
    } else {
        echo "DB Error: " . $conn->error;
    }

} else {
    echo "File upload failed!";
}
?>
