<?php include "db.php"; redirectIfNotLoggedIn(); ?>
<h2>Products</h2>

<?php if (isAdmin()): ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <form method="post">
  <input name="name" placeholder="Name">
  <input name="category" placeholder="Category">
  <input name="price" type="number" step="0.01" placeholder="Price">
  <input name="stock" type="number" placeholder="Stock">
  <select name="status">
    <option value="active">Active</option>
    <option value="inactive">Inactive</option>
  </select>
  <button name="add">Add</button>
</form>
    </body>
    </html>

<?php endif; ?>

<?php
if (isset($_POST['add']) && isAdmin()) {
    $n = $_POST['name'];
    $c = $_POST['category'];
    $p = $_POST['price'];
    $s = $_POST['stock'];
    $st = $_POST['status'];
    $conn->query("INSERT INTO products (name, category, price, stock, status) VALUES ('$n','$c',$p,$s,'$st')");
}

$res = $conn->query("SELECT * FROM products");
echo "<table border=1><tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th></tr>";
while ($row = $res->fetch_assoc()) {
    echo "<tr>
      <td>{$row['name']}</td>
      <td>{$row['category']}</td>
      <td>{$row['price']}</td>
      <td>{$row['stock']}</td>
      <td>{$row['status']}</td>
    </tr>";
}
echo "</table>";
?>