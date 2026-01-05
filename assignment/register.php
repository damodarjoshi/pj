<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <h2>Register</h2>
<form method="post">
  <input name="username" placeholder="Username"><br>
  <input name="email" placeholder="Email"><br>
  <input name="password" type="password" placeholder="Password"><br>
  <button name="register">Register</button>
</form>
</head>
<body>
    
</body>
</html>


<?php
if (isset($_POST['register'])) {
    $u = $_POST['username'];
    $e = $_POST['email'];
    $p = hash('sha256', $_POST['password']);
    $r = "User";
    $conn->query("INSERT INTO users (username, email, password, role) VALUES ('$u','$e','$p','$r')");
    echo "Registered. <a href='login.php'>Login</a>";
}
?>