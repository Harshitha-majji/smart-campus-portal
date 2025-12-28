<?php
$conn = new mysqli("localhost", "root", "", "smart_campus");
$result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Events</title>
    <link rel="stylesheet" href="notices_events.css">
</head>
<body>

<h2>🎉 Events</h2>

<div class="container">
<?php while($row = $result->fetch_assoc()) { ?>
    <div class="card event">
        <h3><?= $row['event_name'] ?></h3>
        <p><?= $row['description'] ?></p>
        <p><strong>📍 Venue:</strong> <?= $row['venue'] ?></p>
        <span>📅 <?= $row['event_date'] ?></span>
    </div>
<?php } ?>
</div>

</body>
</html>
