<?php
include "../inc/db.php";

if(isset($_POST['add'])){
  $name = $_POST['name'];
  $price = $_POST['price'];
  $image = $_POST['image'];
  $desc = $_POST['desc'];

  mysqli_query($conn, "INSERT INTO products (name, price, image, description)
  VALUES ('$name','$price','$image','$desc')");

  echo "Product Added ✅";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Product</title>
</head>

<body>

<h2>Add Product</h2>

<form method="POST">

  <input name="name" placeholder="Name"><br><br>
  <input name="price" placeholder="Price"><br><br>
  <input name="image" placeholder="Image URL"><br><br>
  <textarea name="desc" placeholder="Description"></textarea><br><br>

  <button name="add">Add</button>

</form>

</body>
</html>