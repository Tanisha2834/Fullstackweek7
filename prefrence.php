<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: login.php");
}

if($_SERVER['REQUEST_METHOD']=="POST"){
    setcookie("theme", $_POST['theme'], time()+86400*30);
    header("Location: dashboard.php");
}
include 'style.php';
?>

<div class="card">
<h2>Select Theme</h2>
<form method="post">
<select name="theme">
<option value="light">Light Mode</option>
<option value="dark">Dark Mode</option>
</select>
<button>Save</button>
</form>
</div>
