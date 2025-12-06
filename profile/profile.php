<?php
require_once __DIR__ . '/../includes/db.php';
session_start();
if(empty($_SESSION['user_id'])){
  header('Location: /gadgetshop/auth/login.php'); exit;
}

// Handle logout
if(isset($_GET['logout'])){
  session_destroy();
  header('Location: /gadgetshop/'); exit;
}

// Handle profile update
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])){
  $user_id = intval($_SESSION['user_id']);
  $name = $conn->real_escape_string(trim($_POST['name']));
  $phone = $conn->real_escape_string(trim($_POST['phone']));
  $address = $conn->real_escape_string(trim($_POST['address']));
  
  $conn->query("UPDATE users SET name='$name', phone='$phone', address='$address' WHERE id=$user_id");
  $_SESSION['user_name'] = $name;
  $success_msg = "Profile updated successfully!";
}

// Handle password change
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])){
  $user_id = intval($_SESSION['user_id']);
  $current_password = $_POST['current_password'];
  $new_password = $_POST['new_password'];
  $confirm_password = $_POST['confirm_password'];
  
  // Verify current password
  $result = $conn->query("SELECT password FROM users WHERE id=$user_id");
  $user = $result->fetch_assoc();
  
  if(password_verify($current_password, $user['password'])){
    if($new_password === $confirm_password){
      $hashed = password_hash($new_password, PASSWORD_DEFAULT);
      $conn->query("UPDATE users SET password='$hashed' WHERE id=$user_id");
      $success_msg = "Password changed successfully!";
    } else {
      $error_msg = "New passwords do not match!";
    }
  } else {
    $error_msg = "Current password is incorrect!";
  }
}

// Fetch user data
$user_id = intval($_SESSION['user_id']);
$user_result = $conn->query("SELECT * FROM users WHERE id=$user_id");
$user_data = $user_result->fetch_assoc();

$pageTitle = 'My Profile - GadgetShop';
include __DIR__ . '/../includes/header.php';
?>

<main class="container mt-4">
  <?php if(isset($success_msg)): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i><?php echo $success_msg; ?>
    <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
  </div>
  <?php endif; ?>
  
  <?php if(isset($error_msg)): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_msg; ?>
    <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <div class="row">
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <div class="mb-3">
            <i class="fas fa-user-circle fa-5x text-primary"></i>
          </div>
          <h5><?php echo htmlspecialchars($_SESSION['user_name']); ?></h5>
          <p class="text-muted small mb-3"><?php echo htmlspecialchars($user_data['email']); ?></p>
          <hr>
          <div class="d-grid gap-2">
            <button class="btn btn-primary btn-sm tab-btn" data-tab="profile" onclick="showTab('profile')">
              <i class="fas fa-user me-2"></i>My Profile
            </button>
            <button class="btn btn-outline-primary btn-sm tab-btn" data-tab="orders" onclick="showTab('orders')">
              <i class="fas fa-box me-2"></i>My Orders
            </button>
            <button class="btn btn-outline-primary btn-sm tab-btn" data-tab="settings" onclick="showTab('settings')">
              <i class="fas fa-cog me-2"></i>Settings
            </button>
            <a href="?logout=1" class="btn btn-outline-danger btn-sm">
              <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-9">
      <!-- Profile Tab -->
      <div class="tab-content" id="profileTab">
        <div class="card shadow-sm">
          <div class="card-body">
            <h4 class="mb-4"><i class="fas fa-user me-2"></i>Profile Information</h4>
            <form method="POST">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Full Name *</label>
                  <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user_data['name']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" class="form-control" value="<?php echo htmlspecialchars($user_data['email']); ?>" disabled>
                  <small class="text-muted">Email cannot be changed</small>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>" placeholder="Enter phone number">
              </div>
              <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3" placeholder="Enter your address"><?php echo htmlspecialchars($user_data['address'] ?? ''); ?></textarea>
              </div>
              <button type="submit" name="update_profile" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Save Changes
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- Orders Tab -->
      <div class="tab-content" id="ordersTab" style="display:none;">
        <div class="card shadow-sm">
          <div class="card-body">
            <h4 class="mb-3"><i class="fas fa-box me-2"></i>My Orders</h4>
          <?php
          $uid = intval($_SESSION['user_id']);
          $res = $conn->query("SELECT id,total,status,created_at FROM orders WHERE user_id=$uid ORDER BY created_at DESC LIMIT 20");
          if($res->num_rows === 0):
          ?>
          <div class="text-center py-4">
            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
            <p class="text-muted">No orders yet. Start shopping!</p>
            <a href="/gadgetshop/products/list.php" class="btn btn-primary">Browse Products</a>
          </div>
          <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Order ID</th>
                  <th>Date</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
              <?php while($o = $res->fetch_assoc()): 
                $statusClass = match($o['status']){
                  'Delivered' => 'success',
                  'Shipped' => 'info',
                  'Packed' => 'warning',
                  'Cancelled', 'Returned' => 'danger',
                  default => 'secondary'
                };
              ?>
              <tr>
                <td><strong>#<?php echo $o['id']; ?></strong></td>
                <td><?php echo date('M d, Y', strtotime($o['created_at'])); ?></td>
                <td>৳<?php echo number_format($o['total'],2); ?></td>
                <td><span class="badge bg-<?php echo $statusClass; ?>"><?php echo htmlspecialchars($o['status']); ?></span></td>
                <td>
                  <button class="btn btn-sm btn-outline-primary">View Details</button>
                </td>
              </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
          </div>
          <?php endif; ?>
        </div>
      </div>
      </div>

      <!-- Settings Tab -->
      <div class="tab-content" id="settingsTab" style="display:none;">
        <div class="card shadow-sm">
          <div class="card-body">
            <h4 class="mb-4"><i class="fas fa-cog me-2"></i>Account Settings</h4>
            
            <h5 class="mb-3">Change Password</h5>
            <form method="POST">
              <div class="mb-3">
                <label class="form-label">Current Password *</label>
                <input type="password" name="current_password" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">New Password *</label>
                <input type="password" name="new_password" class="form-control" minlength="6" required>
                <small class="text-muted">Minimum 6 characters</small>
              </div>
              <div class="mb-3">
                <label class="form-label">Confirm New Password *</label>
                <input type="password" name="confirm_password" class="form-control" minlength="6" required>
              </div>
              <button type="submit" name="change_password" class="btn btn-primary">
                <i class="fas fa-key me-2"></i>Change Password
              </button>
            </form>
            
            <hr class="my-4">
            
            <h5 class="mb-3 text-danger">Danger Zone</h5>
            <p class="text-muted">Once you delete your account, there is no going back. Please be certain.</p>
            <button class="btn btn-outline-danger" onclick="alert('Account deletion feature coming soon!')">
              <i class="fas fa-trash me-2"></i>Delete Account
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
function showTab(tabName) {
  // Hide all tabs
  document.querySelectorAll('.tab-content').forEach(tab => {
    tab.style.display = 'none';
  });
  
  // Show selected tab
  document.getElementById(tabName + 'Tab').style.display = 'block';
  
  // Update active button state
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.classList.remove('btn-primary');
    btn.classList.add('btn-outline-primary');
  });
  
  // Set clicked button as active
  document.querySelector('.tab-btn[data-tab="' + tabName + '"]').classList.remove('btn-outline-primary');
  document.querySelector('.tab-btn[data-tab="' + tabName + '"]').classList.add('btn-primary');
}

// Show profile tab by default
document.addEventListener('DOMContentLoaded', function() {
  showTab('profile');
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
