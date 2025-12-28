<?php
session_start();

/* 1. Database connection */
$conn = new mysqli("localhost", "root", "", "smart_campus");

if ($conn->connect_error) {
    die("Database connection failed");
}

/* 2. Get form data */
$role = $_POST['role'];        // student / teacher / admin
$username = $_POST['username'];
$password = $_POST['password'];

/* 3. Check user credentials */
$sql = "SELECT * FROM users 
        WHERE role='$role' 
        AND username='$username' 
        AND password='$password'";

$result = $conn->query($sql);

if ($result->num_rows == 1) {

    $_SESSION['username'] = $username;
    $_SESSION['role'] = $role;

    /* 4. STUDENT LOGIN */
    if ($role === "student") {

        $branchQuery = "SELECT branch FROM students WHERE username='$username'";
        $branchResult = $conn->query($branchQuery);

        if ($branchResult->num_rows == 1) {
            $row = $branchResult->fetch_assoc();
            $_SESSION['branch'] = $row['branch'];
        } else {
            die("Student branch not found");
        }

        header("Location: student_dashboard.html");
        exit();
    }

    /* 5. TEACHER LOGIN */
    elseif ($role === "teacher") {
        header("Location: teacher_dashboard.html");
        exit();
    }

    /* 6. ADMIN LOGIN */
    elseif ($role === "admin") {
        header("Location: admin_dashboard.html");
        exit();
    }

} else {
    echo "<script>
            alert('Invalid username or password');
            window.location.href='login.html';
          </script>";
}

$conn->close();
?>
