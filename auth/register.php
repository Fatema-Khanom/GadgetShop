<?php
require_once __DIR__ . '/../includes/db.php';
session_start();
$pageTitle = 'Register - GadgetShop';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  // Use password_hash for secure storage
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $conn->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
  $stmt->bind_param('sss',$name,$email,$hash);
  if($stmt->execute()){
    $_SESSION['user_id'] = $stmt->insert_id;
    $_SESSION['user_name'] = $name;
    header('Location: /gadgetshop/profile/profile.php'); exit;
  } else {
    $error = 'Registration failed or email exists';
  }
}
include __DIR__ . '/../includes/header.php';
?>

<main class="container mt-5" style="max-width:520px;">
  <h3>Create account</h3>
  <?php if(!empty($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label>Name</label><input name="name" class="form-control" required></div>
    <div class="mb-3"><label>Email</label><input name="email" type="email" class="form-control" required></div>
    <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
    <button class="btn btn-primary">Register</button>
  </form>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
