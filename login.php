<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: data.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
<form action="proses_login.php" method="POST">
    <label>Username</label><br>
    <input type="text" name="username" maxlength="50" required autofocus> 
    <br><br>

     <label>Password</label><br>
    <input type="password" name="password" maxlength="100" required>
    <br><br>
    
    <button type="submit" name="login">Login</button>
</form>
</body>
</html>