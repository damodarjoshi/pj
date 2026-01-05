<?php include "db.php"; redirectIfNotLoggedIn(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <h2>Welcome <?= $_SESSION['username'] ?> (<?= $_SESSION['role'] ?>)</h2>
<ul>
  <li><a href="products.php">Manage Products</a></li>
  <li><a href="employees.php">Manage Employees</a></li>
  <li><a href="suppliers.php">Manage Suppliers</a></li>
  <li><a href="logout.php">Logout</a></li>
</ul>
</head>
<body>
    
</body>
</html>
