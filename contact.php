<?php
require_once __DIR__ . '/../includes/db.php';
session_start();
$pageTitle = 'Contact Us - GadgetShop';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  // In production, send email or save to database
  $success = 'Thank you for contacting us! We will get back to you within 24 hours.';
}

include __DIR__ . '/../includes/header.php';
?>

<main class="container mt-4 mb-5">
  <div class="text-center mb-5">
    <h2>Contact Us</h2>
    <p class="text-muted">We'd love to hear from you</p>
  </div>

  <div class="row">
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h4 class="mb-4">Send us a message</h4>
          
          <?php if($success): ?>
          <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
          <?php endif; ?>
          
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input name="name" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input name="email" type="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Subject</label>
              <input name="subject" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Message</label>
              <textarea name="message" class="form-control" rows="5" required></textarea>
            </div>
            <button class="btn btn-primary w-100">Send Message</button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card shadow-sm mb-3">
        <div class="card-body">
          <h5><i class="fas fa-map-marker-alt text-primary me-2"></i>Address</h5>
          <p class="mb-0">123 Tech Street, Electronic City<br>Bangalore, Karnataka 560100<br>India</p>
        </div>
      </div>

      <div class="card shadow-sm mb-3">
        <div class="card-body">
          <h5><i class="fas fa-phone text-primary me-2"></i>Phone</h5>
          <p class="mb-0">+91-1234567890<br>Mon-Sat: 9 AM - 6 PM IST</p>
        </div>
      </div>

      <div class="card shadow-sm mb-3">
        <div class="card-body">
          <h5><i class="fas fa-envelope text-primary me-2"></i>Email</h5>
          <p class="mb-0">support@gadgetshop.com<br>sales@gadgetshop.com</p>
        </div>
      </div>

      <div class="card shadow-sm">
        <div class="card-body">
          <h5><i class="fas fa-share-alt text-primary me-2"></i>Follow Us</h5>
          <div class="d-flex gap-3">
            <a href="#" class="btn btn-outline-primary"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="btn btn-outline-info"><i class="fab fa-twitter"></i></a>
            <a href="#" class="btn btn-outline-danger"><i class="fab fa-instagram"></i></a>
            <a href="#" class="btn btn-outline-primary"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
