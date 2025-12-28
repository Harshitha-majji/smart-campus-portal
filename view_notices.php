<?php
$conn = new mysqli("localhost", "root", "", "smart_campus");
$result = $conn->query("SELECT * FROM notices ORDER BY posted_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notices</title>
    <link rel="stylesheet" href="student.css">
</head>
<body>

<h2>📢 Notices</h2>

<?php while($row = $result->fetch_assoc()) { ?>
<div class="notice-box">
    <h3><?= $row['title'] ?></h3>
    <p><?= $row['message'] ?></p>
    <small>Posted by <?= $row['posted_by'] ?> | <?= $row['posted_at'] ?></small>
</div>
<?php } ?>

</body>
</html>
