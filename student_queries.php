<?php
session_start();
$conn = new mysqli("localhost", "root", "", "smart_campus");

if (isset($_POST['ask'])) {
    $student = $_SESSION['username'];
    $question = $_POST['question'];

    $sql = "INSERT INTO queries (student_username, question)
            VALUES ('$student', '$question')";

    $conn->query($sql);

    echo "<script>alert('Query submitted successfully');</script>";
}

$result = $conn->query("SELECT * FROM queries WHERE student_username='{$_SESSION['username']}'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ask Query</title>
    <link rel="stylesheet" href="student.css">
</head>
<body>

<h2>❓ Ask Your Doubt</h2>

<form method="POST">
    <textarea name="question" placeholder="Type your question here..." required></textarea>
    <button name="ask">Submit</button>
</form>

<h3>📜 Your Queries</h3>

<?php while ($row = $result->fetch_assoc()) { ?>
<div class="query-box">
    <b>Q:</b> <?= $row['question'] ?><br>
    <b>Answer:</b> <?= $row['answer'] ?? 'Not answered yet' ?>
</div>
<?php } ?>

</body>
</html>
