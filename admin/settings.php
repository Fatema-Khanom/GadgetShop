<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/auth_check.php';
requireSuper(); // only super admin can change settings

// Create settings table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS settings (
  setting_key VARCHAR(100) PRIMARY KEY,
  setting_value TEXT
)");

// Initialize defaults
$defaults = [
  'payment_gateway' => 'razorpay',
  'razorpay_key_id' => '',
  'razorpay_key_secret' => '',
  'stripe_publishable_key' => '',
  'stripe_secret_key' => '',
  'cod_enabled' => '1',
  'currency' => 'INR',
  'tax_rate' => '18',
  'shipping_flat_rate' => '50'
];

foreach($defaults as $k => $v){
  $conn->query("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES ('$k', '$v')");
}

$success = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  foreach($_POST as $key => $val){
    $stmt = $conn->prepare("UPDATE settings SET setting_value=? WHERE setting_key=?");
    $stmt->bind_param('ss', $val, $key);
    $stmt->execute();
  }
  $success = 'Settings saved successfully!';
}

// Load current settings
$settings = [];
$res = $conn->query("SELECT setting_key, setting_value FROM settings");
while($r = $res->fetch_assoc()){
  $settings[$r['setting_key']] = $r['setting_value'];
}

$pageTitle = 'Settings - Admin';
include __DIR__ . '/includes/admin_header.php';
include __DIR__ . '/includes/admin_sidebar.php';
?>

<div class="main-content">
  <div class="top-bar">
    <div>
      <h4 class="mb-0"><i class="fas fa-cog me-2"></i>Admin Settings</h4>
      <small class="text-muted">Configure payment gateways and store settings</small>
    </div>
    <div class="d-flex gap-3 align-items-center">
      <div class="dropdown">
        <div class="admin-navbar-profile" data-mdb-toggle="dropdown" aria-expanded="false">
          <div class="admin-avatar-sm">
            <?php echo strtoupper(substr($_SESSION['admin_name'], 0, 1)); ?>
          </div>
          <div class="admin-info">
            <strong><?php echo htmlspecialchars($_SESSION['admin_name']); ?></strong>
            <small><?php echo ucfirst($_SESSION['admin_role']); ?></small>
          </div>
          <i class="fas fa-chevron-down"></i>
        </div>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="/gadgetshop/admin/settings.php"><i class="fas fa-cog me-2"></i>Settings</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="/gadgetshop/admin/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
        </ul>
      </div>
    </div>
  </div>

  <?php if($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

  <div class="card shadow-sm">
    <div class="card-body">
      <form method="post">
        <h5 class="mb-3">Payment Gateway</h5>
        <div class="mb-3">
          <label class="form-label">Active Gateway</label>
          <select name="payment_gateway" class="form-control">
            <option value="razorpay" <?php if($settings['payment_gateway']==='razorpay') echo 'selected'; ?>>Razorpay</option>
            <option value="stripe" <?php if($settings['payment_gateway']==='stripe') echo 'selected'; ?>>Stripe</option>
          </select>
        </div>

        <h6 class="mt-4">Razorpay Credentials</h6>
        <div class="mb-3">
          <label class="form-label">Razorpay Key ID</label>
          <input name="razorpay_key_id" class="form-control" value="<?php echo htmlspecialchars($settings['razorpay_key_id']); ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Razorpay Key Secret</label>
          <input name="razorpay_key_secret" type="password" class="form-control" value="<?php echo htmlspecialchars($settings['razorpay_key_secret']); ?>">
        </div>

        <h6 class="mt-4">Stripe Credentials</h6>
        <div class="mb-3">
          <label class="form-label">Stripe Publishable Key</label>
          <input name="stripe_publishable_key" class="form-control" value="<?php echo htmlspecialchars($settings['stripe_publishable_key']); ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Stripe Secret Key</label>
          <input name="stripe_secret_key" type="password" class="form-control" value="<?php echo htmlspecialchars($settings['stripe_secret_key']); ?>">
        </div>

        <h5 class="mt-4">Other Settings</h5>
        <div class="row">
          <div class="col-md-4 mb-3">
            <label class="form-label">Cash on Delivery</label>
            <select name="cod_enabled" class="form-control">
              <option value="1" <?php if($settings['cod_enabled']==='1') echo 'selected'; ?>>Enabled</option>
              <option value="0" <?php if($settings['cod_enabled']==='0') echo 'selected'; ?>>Disabled</option>
            </select>
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Currency</label>
            <input name="currency" class="form-control" value="<?php echo htmlspecialchars($settings['currency']); ?>">
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Tax Rate (%)</label>
            <input name="tax_rate" type="number" step="0.01" class="form-control" value="<?php echo htmlspecialchars($settings['tax_rate']); ?>">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Flat Shipping Rate (৳)</label>
          <input name="shipping_flat_rate" type="number" step="0.01" class="form-control" value="<?php echo htmlspecialchars($settings['shipping_flat_rate']); ?>">
        </div>

        <button class="btn btn-primary">Save Settings</button>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
