<?php include "inc/header.php"; ?>

<div class="container mt-5">

  <h2 class="mb-4 text-center">Checkout </h2>


  <a href="cart.php" class="btn btn-secondary mb-4">← Back to Cart</a>

  <form action="checkout_process.php" method="POST">

    <div class="mb-3">
      <label for="name" class="form-label">Full Name</label>
      <input type="text" name="name" id="name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" name="email" id="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="address" class="form-label">Address</label>
      <input type="text" name="address" id="address" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="phone" class="form-label">Phone</label>
      <input type="text" name="phone" id="phone" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">
      Place Order ✅
    </button>

  </form>

</div>

<?php include "inc/footer.php"; ?>