<?php
include "../inc/db.php";

$id = $_GET['id'];

if(isset($_POST['update'])){
  $name = $_POST['name'];
  $price = $_POST['price'];

  mysqli_query($conn, "UPDATE products SET name='$name', price='$price' WHERE id=$id");

  echo "Updated ✅";
}

$q = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$data = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit</title>
</head>

<body>

<h2>Edit Product</h2>

<form method="POST">

  <input name="name" value="<?php echo $data['name']; ?>"><br><br>
  <input name="price" value="<?php echo $data['price']; ?>"><br><br>

  <button name="update">Update</button>

</form>

</body>
</html>