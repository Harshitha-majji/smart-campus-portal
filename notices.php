<?php
$conn = new mysqli("localhost", "root", "", "smart_campus");
$result = $conn->query("SELECT * FROM notices ORDER BY posted_on DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notices</title>
    <link rel="stylesheet" href="notices_events.css">
</head>
<body>

<h2>📢 Notices</h2>

<div class="container">
<?php while($row = $result->fetch_assoc()) { ?>
    <div class="card notice">
        <h3><?= $row['title'] ?></h3>
        <p><?= $row['description'] ?></p>
        <span>📅 <?= $row['posted_on'] ?></span>
    </div>
<?php } ?>
</div>

</body>
</html>
