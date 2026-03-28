<?php
session_start();
include "inc/db.php";

if(isset($_GET['add'])){
  $id = $_GET['add'];
  $_SESSION['cart'][] = $id;
}
?>
<?php include "inc/header.php"; ?>

<div class="container mt-5">

  <h2 class="mb-4">Your Cart</h2>

  <?php if(empty($_SESSION['cart'])) { ?>

    <div class="alert alert-warning text-center">
      Your cart is empty
    </div>

  <?php } else { ?>

  <table class="table table-bordered text-center">

    <thead class="table-dark">
      <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Action</th>
      </tr>
    </thead>

    <tbody>

      <?php 
      $total = 0;

      foreach($_SESSION['cart'] as $index => $itemId){

        $q = mysqli_query($conn, "SELECT * FROM products WHERE id = $itemId");
        $item = mysqli_fetch_assoc($q);

        $total += $item['price'];
      ?>

      <tr>
        <td><?php echo $item['name']; ?></td>
        <td><?php echo $item['price']; ?> EGP</td>
        <td>
          <a href="delete.php?index=<?php echo $index; ?>" class="btn btn-danger btn-sm">
           delete
          </a>
        </td>
      </tr>

      <?php } ?>

    </tbody>

  </table>

  <div class="text-end">
    <h4>Total: <?php echo $total; ?> EGP</h4>
    <a href="checkout.php" class="btn btn-success mt-2">
      Checkout 💳
    </a>
  </div>

  <?php } ?>

</div>

<?php include "inc/footer.php"; ?>