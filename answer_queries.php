<?php
session_start();
$conn = new mysqli("localhost", "root", "", "smart_campus");

if (isset($_POST['reply'])) {
    $id = $_POST['id'];
    $answer = $_POST['answer'];

    $conn->query("UPDATE queries 
                  SET answer='$answer', answered_at=NOW() 
                  WHERE id=$id");

    echo "<script>alert('Reply sent');</script>";
}

$result = $conn->query("SELECT * FROM queries ORDER BY asked_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Answer Queries</title>
    <link rel="stylesheet" href="teacher.css">
</head>
<body>

<h2>📩 Student Queries</h2>

<?php while ($row = $result->fetch_assoc()) { ?>
<div class="query-box">
    <p><b>Student:</b> <?= $row['student_username'] ?></p>
    <p><b>Question:</b> <?= $row['question'] ?></p>

    <?php if ($row['answer'] == NULL) { ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <textarea name="answer" placeholder="Write answer..." required></textarea>
            <button name="reply">Submit Answer</button>
        </form>
    <?php } else { ?>
        <p><b>Answer:</b> <?= $row['answer'] ?></p>
    <?php } ?>
</div>
<?php } ?>

</body>
</html>
