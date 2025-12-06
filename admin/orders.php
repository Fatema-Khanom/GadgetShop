<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/auth_check.php';

// Handle status update
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])){
  $order_id = intval($_POST['order_id']);
  $status = $_POST['status'];
  $stmt = $conn->prepare('UPDATE orders SET status=? WHERE id=?');
  $stmt->bind_param('si', $status, $order_id);
  $stmt->execute();
  header('Location: orders.php'); exit;
}

$pageTitle = 'Manage Orders - Admin';
include __DIR__ . '/includes/admin_header.php';
include __DIR__ . '/includes/admin_sidebar.php';
?>

<div class="main-content">
  <div class="top-bar">
    <div>
      <h4 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Manage Orders</h4>
      <small class="text-muted">View and update order status</small>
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

  <div class="card shadow-sm">
    <div class="card-body">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>User</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $res = $conn->query("SELECT o.*, u.name as user_name, u.email 
                               FROM orders o 
                               LEFT JOIN users u ON o.user_id = u.id 
                               ORDER BY o.created_at DESC LIMIT 50");
          while($o = $res->fetch_assoc()):
          ?>
          <tr>
            <td>#<?php echo $o['id']; ?></td>
            <td>
              <?php if($o['user_name']): ?>
              <?php echo htmlspecialchars($o['user_name']); ?><br>
              <small class="text-muted"><?php echo htmlspecialchars($o['email']); ?></small>
              <?php else: ?>
              <em class="text-muted">Guest</em>
              <?php endif; ?>
            </td>
            <td>৳<?php echo number_format($o['total'],2); ?></td>
            <td>
              <form method="post" class="d-inline">
                <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                <select name="status" class="form-select form-select-sm" style="width:auto;display:inline-block;" onchange="if(confirm('Update status?')) this.form.submit();">
                  <option value="Pending" <?php if($o['status']==='Pending') echo 'selected'; ?>>Pending</option>
                  <option value="Packed" <?php if($o['status']==='Packed') echo 'selected'; ?>>Packed</option>
                  <option value="Shipped" <?php if($o['status']==='Shipped') echo 'selected'; ?>>Shipped</option>
                  <option value="Delivered" <?php if($o['status']==='Delivered') echo 'selected'; ?>>Delivered</option>
                  <option value="Cancelled" <?php if($o['status']==='Cancelled') echo 'selected'; ?>>Cancelled</option>
                  <option value="Returned" <?php if($o['status']==='Returned') echo 'selected'; ?>>Returned</option>
                </select>
                <input type="hidden" name="update_status" value="1">
              </form>
            </td>
            <td><?php echo date('M d, Y', strtotime($o['created_at'])); ?></td>
            <td>
              <button class="btn btn-sm btn-info" title="View Details">
                <i class="fas fa-eye"></i>
              </button>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
