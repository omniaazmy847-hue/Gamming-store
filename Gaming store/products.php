<?php
include "inc/header.php";
include "inc/db.php";

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<div class="container mt-5">

  <a href="index.php" class="btn btn-secondary mb-4">← Back to Home</a>

  <h2 class="mb-4 text-center">Our Products</h2>

  <div class="row">

    <?php while($product = mysqli_fetch_assoc($result)) { ?>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">

          <img src="<?php echo $product['image']; ?>" class="img-fluid rounded shadow" alt="<?php echo $product['name']; ?>">

          <div class="card-body d-flex flex-column">

            <h5 class="card-title"><?php echo $product['name']; ?></h5>
            <p class="text-success"><?php echo $product['price']; ?> EGP</p>

            <div class="mt-auto">

              <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm mb-2 w-100">
                See Details
              </a>

              <a href="cart.php?add=<?php echo $product['id']; ?>" class="btn btn-success btn-sm w-100">
                Add to Cart
              </a>

            </div>
          </div>

        </div>
      </div>
    <?php } ?>

  </div>

</div>

<?php include "inc/footer.php"; ?>