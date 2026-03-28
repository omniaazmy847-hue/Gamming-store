<?php include "inc/header.php"; ?>

<div class="container mt-5">

  <h2 class="mb-4 text-center">Contact Us</h2>
  <p class="text-center text-muted">
    Have any questions? Reach out to us and we'll get back to you as soon as possible!
  </p>

  <div class="row justify-content-center">

    <div class="col-md-6">
      <form action="contact_process.php" method="POST">

        <div class="mb-3">
          <label for="name" class="form-label">Full Name</label>
          <input type="text" name="name" id="name" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="message" class="form-label">Message</label>
          <textarea name="message" id="message" rows="5" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">
          Send Message
        </button>

      </form>
    </div>

    <div class="col-md-4">
      <div class="mt-4 mt-md-0 p-3 border rounded shadow-sm">
        <h5>Our Info</h5>
        <p><strong>Email:</strong> support@gamingstore.com</p>
        <p><strong>Phone:</strong> +20 123 456 7890</p>
        <p><strong>Address:</strong> Mansoura, Egypt</p>
      </div>
    </div>

  </div>

</div>

<?php include "inc/footer.php"; ?>