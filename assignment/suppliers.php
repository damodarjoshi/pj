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
  <input name="supplier_name" placeholder="Supplier Name">
  <input name="contact_person" placeholder="Contact Person">
  <input name="phone" placeholder="Phone">
  <input name="email" placeholder="Email">
  <textarea name="address" placeholder="Address"></textarea>
  <select name="status">
    <option value="active">Active</option>
    <option value="inactive">Inactive</option>
  </select>
  <button name="add">Add Supplier</button>
</form>
<?php endif; ?>
</body>
</html>
<h2>Suppliers</h2>



<?php
if (isset($_POST['add']) && isAdmin()) {
    $n = $_POST['supplier_name'];
    $c = $_POST['contact_person'];
    $p = $_POST['phone'];
    $e = $_POST['email'];
    $a = $_POST['address'];
    $st = $_POST['status'];
    $conn->query("INSERT INTO suppliers (supplier_name,contact_person,phone,email,address,status) 
                  VALUES ('$n','$c','$p','$e','$a','$st')");
}

$res = $conn->query("SELECT * FROM suppliers");
echo "<table border=1><tr><th>Name</th><th>Contact</th><th>Phone</th><th>Email</th><th>Address</th><th>Status</th></tr>";
while ($row = $res->fetch_assoc()) {
    echo "<tr>
      <td>{$row['supplier_name']}</td>
      <td>{$row['contact_person']}</td>
      <td>{$row['phone']}</td>
      <td>{$row['email']}</td>
      <td>{$row['address']}</td>
      <td>{$row['status']}</td>
    </tr>";
}
echo "</table>";
?>