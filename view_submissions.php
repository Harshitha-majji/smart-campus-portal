<?php
$conn = new mysqli("localhost", "root", "", "smart_campus");

$sql = "
SELECT 
    a.title,
    s.student_username,
    s.file_name,
    s.submitted_on
FROM assignment_submissions s
JOIN assignments a ON s.assignment_id = a.id
ORDER BY s.submitted_on DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submissions</title>
</head>
<body>

<h2>📥 Student Submissions</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Assignment</th>
    <th>Student</th>
    <th>File</th>
    <th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['title'] ?></td>
    <td><?= $row['student_username'] ?></td>
    <td>
        <a href="uploads/<?= $row['file_name'] ?>" download>Download</a>
    </td>
    <td><?= $row['submitted_on'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
