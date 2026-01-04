<?php
session_start();
require 'db.php';
$message = "";

if (isset($_POST['login'])) {
    $id = $_POST['student_id'];
    $pass = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM students WHERE student_id='$id'");
    $row = mysqli_fetch_assoc($res);

    if ($row && password_verify($pass, $row['password'])) {
        $_SESSION['logged_in'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Invalid login details";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>Student Login</h2>

    <?php if($message) echo "<p class='error'>$message</p>"; ?>

    <form method="post">
        <input type="email" name="student_id" placeholder="Email / Student ID" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>
</div>

</body>
</html>
