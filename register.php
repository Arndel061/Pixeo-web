<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = "Registration successful 🎉 — Now login";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body style="text-align:center; padding-top:100px;">

<h2>Register 📝</h2>

<?php if ($message): ?>
    <p style="color:green;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="post">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Register</button>
</form>

<p><a href="login.php">Back to Login</a></p>

</body>
</html>