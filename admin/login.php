<?php
require_once __DIR__ . '/../includes/db.php';
session_start();

// If already logged in as admin, redirect to dashboard
if(!empty($_SESSION['admin_id'])){
  header('Location: /gadgetshop/admin/dashboard.php'); exit;
}

$pageTitle = 'Admin Login - GadgetShop';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $email = $_POST['email'] ?? '';
  $pass = $_POST['password'] ?? '';
  
  $stmt = $conn->prepare('SELECT id, password, name, role FROM admin_users WHERE email=? LIMIT 1');
  $stmt->bind_param('s', $email);
  $stmt->execute();
  $res = $stmt->get_result();
  
  if($admin = $res->fetch_assoc()){
    // Support both plain (for demo admin) and hashed passwords
    if($admin['password'] === $pass || password_verify($pass, $admin['password'])){
      $_SESSION['admin_id'] = $admin['id'];
      $_SESSION['admin_name'] = $admin['name'];
      $_SESSION['admin_role'] = $admin['role'];
      header('Location: /gadgetshop/admin/dashboard.php'); exit;
    }
  }
  $error = 'Invalid admin credentials';
}

include __DIR__ . '/../includes/header.php';
?>

<main class="container mt-5" style="max-width:480px;">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="text-center mb-4">Admin Login</h3>
      <?php if($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input name="email" type="email" class="form-control" required autofocus>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Login to Admin Panel</button>
      </form>
      <div class="text-center mt-3">
        <small><a href="/gadgetshop/">Back to Site</a></small>
      </div>
      
      <!-- Default Admin Credentials -->
      <div class="alert alert-info mt-4 mb-0">
        <h6 class="mb-2"><i class="fas fa-info-circle me-2"></i>Default Admin Login:</h6>
        <small>
          <strong>Email:</strong> admin@gadgetshop.com<br>
          <strong>Password:</strong> admin123
        </small>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
