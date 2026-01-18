<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body style="text-align:center; padding-top:100px;">

<h1>Dashboard 📊</h1>
<p>Welcome, <b><?php echo $_SESSION["user"]; ?></b></p>

<a href="index.php">Home</a> |
<a href="logout.php">Logout</a>

</body>
</html>