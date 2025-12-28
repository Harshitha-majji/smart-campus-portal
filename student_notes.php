<?php
$conn = new mysqli("localhost", "root", "", "smart_campus");

$result = $conn->query("SELECT * FROM notes ORDER BY uploaded_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Study Notes</title>
    <link rel="stylesheet" href="student.css">
</head>
<body>

<h2>📚 Study Notes</h2>

<table>
<tr>
    <th>Subject</th>
    <th>Title</th>
    <th>Download</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['subject'] ?></td>
    <td><?= $row['title'] ?></td>
    <td>
        <a href="uploads/<?= $row['file_name'] ?>" download>
            Download
        </a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
