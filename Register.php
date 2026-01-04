<?php
require 'db.php';
$message = "";

if (isset($_POST['register'])) {
    $student_id = trim($_POST['student_id']);
    $password = trim($_POST['password']);

    if (!filter_var($student_id, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters";
    } else {
        // Use prepared statements to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
        $stmt->bind_param("s", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $message = "User already registered";
        } else {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $insert_stmt = $conn->prepare("INSERT INTO students(student_id, password) VALUES(?, ?)");
            $insert_stmt->bind_param("ss", $student_id, $hashed_password);
            if ($insert_stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $message = "Registration failed. Please try again.";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>Student Register</h2>

    <?php if($message) echo "<p class='error'>$message</p>"; ?>

    <form method="post">
        <input type="email" name="student_id" placeholder="Email / Student ID" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>

    <a href="login.php">Already have an account? Login</a>
</div>

</body>
</html>
