<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>Dashboard</h2>
    <p style="text-align:center">Welcome to Student Portal</p>

    <a href="logout.php">Logout</a>
</div>

</body>
</html>
