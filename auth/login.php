<?php
require_once __DIR__ . '/../includes/db.php';
session_start();
$pageTitle = 'Login - GadgetShop';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $email = $_POST['email'] ?? '';
  $pass = $_POST['password'] ?? '';
  $stmt = $conn->prepare('SELECT id, password, name FROM users WHERE email=? LIMIT 1');
  $stmt->bind_param('s', $email);
  $stmt->execute();
  $res = $stmt->get_result();
  if($u = $res->fetch_assoc()){
    // NOTE: demo uses plain compare if passwords are plain in DB. Replace with password_verify if hashed.
    if($u['password'] === $pass || password_verify($pass, $u['password'])){
      $_SESSION['user_id'] = $u['id'];
      $_SESSION['user_name'] = $u['name'];
      header('Location: /gadgetshop/profile/profile.php'); exit;
    }
  }
  $error = 'Invalid credentials';
}
include __DIR__ . '/../includes/header.php';
?>

<main class="container mt-5" style="max-width:520px;">
  <h3>Login</h3>
  <?php if(!empty($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label>Email</label><input name="email" class="form-control" required></div>
    <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
    <button class="btn btn-primary">Login</button>
    <a href="register.php" class="btn btn-link">Register</a>
  </form>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
