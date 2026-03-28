<?php
include "inc/header.php";
include "inc/db.php";

if(isset($_GET['id'])){
  $id = $_GET['id'];
  $q = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
  $product = mysqli_fetch_assoc($q);
} else {
  echo "<div class='container mt-5'><p>Product not found</p></div>";
  exit;
}
?>

<div class="container mt-5">

  <div class="row">

    <div class="col-md-6">
      <img src="<?php echo $product['image']; ?>" class="img-fluid rounded shadow">
    </div>

    <div class="col-md-6">
      <h2><?php echo $product['name']; ?></h2>
      <h4 class="text-success"><?php echo $product['price']; ?> EGP</h4>
      <p><?php echo $product['description']; ?></p>

      <a href="cart.php?add=<?php echo $product['id']; ?>" class="btn btn-primary btn-lg">
        Add to Cart
      </a>

      <a href="products.php" class="btn btn-secondary btn-lg">
        Back to Products
      </a>
    </div>

  </div>

  <div class="mt-5">
    <h5>Product Details</h5>
    <ul>
      <li>High quality materials</li>
      <li>Fast delivery</li>
      <li>Best prices guaranteed</li>
    </ul>
  </div>

</div>

<?php include "inc/footer.php"; ?>