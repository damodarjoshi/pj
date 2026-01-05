<?php include "db.php"; redirectIfNotLoggedIn(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
</head>
<body>
    <?php if (isAdmin()): ?>
<form method="post">
  <input name="full_name" placeholder="Full Name">
  <input name="email" placeholder="Email">
  <input name="phone" placeholder="Phone">
  <input name="department" placeholder="Department">
  <input name="salary" type="number" step="0.01" placeholder="Salary">
  <input name="joining_date" type="date">
  <button name="add">Add Employee</button>
</form>
<?php endif; ?>
</body>
</html>
<h2>Employees</h2>



<?php
if (isset($_POST['add']) && isAdmin()) {
    $n = $_POST['full_name'];
    $e = $_POST['email'];
    $p = $_POST['phone'];
    $d = $_POST['department'];
    $s = $_POST['salary'];
    $j = $_POST['joining_date'];
    $conn->query("INSERT INTO employees (full_name,email,phone,department,salary,joining_date) 
                  VALUES ('$n','$e','$p','$d',$s,'$j')");
}

$res = $conn->query("SELECT * FROM employees");
echo "<table border=1><tr><th>Name</th><th>Email</th><th>Phone</th><th>Department</th><th>Salary</th><th>Joining Date</th></tr>";
while ($row = $res->fetch_assoc()) {
    echo "<tr>
      <td>{$row['full_name']}</td>
      <td>{$row['email']}</td>
      <td>{$row['phone']}</td>
      <td>{$row['department']}</td>
      <td>{$row['salary']}</td>
      <td>{$row['joining_date']}</td>
    </tr>";
}
echo "</table>";
?>