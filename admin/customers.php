<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/auth_check.php';

$pageTitle = 'Manage Customers - Admin';
include __DIR__ . '/includes/admin_header.php';
include __DIR__ . '/includes/admin_sidebar.php';
?>

<div class="main-content">
  <div class="top-bar">
    <div>
      <h4 class="mb-0"><i class="fas fa-users me-2"></i>Manage Customers</h4>
      <small class="text-muted">View all registered customers</small>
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

  <div class="row g-3 mb-4">
    <!-- Statistics Cards -->
    <div class="col-md-3">
      <div class="card border-0 shadow-sm bg-primary text-white">
        <div class="card-body text-center">
          <i class="fas fa-users fa-2x mb-2"></i>
          <h3 class="mb-0">
            <?php 
            $total_users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
            echo $total_users;
            ?>
          </h3>
          <small>Total Customers</small>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm bg-success text-white">
        <div class="card-body text-center">
          <i class="fas fa-user-check fa-2x mb-2"></i>
          <h3 class="mb-0">
            <?php 
            $active_users = $conn->query("SELECT COUNT(DISTINCT user_id) as c FROM orders")->fetch_assoc()['c'];
            echo $active_users;
            ?>
          </h3>
          <small>Active Buyers</small>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm bg-info text-white">
        <div class="card-body text-center">
          <i class="fas fa-user-plus fa-2x mb-2"></i>
          <h3 class="mb-0">
            <?php 
            $new_today = $conn->query("SELECT COUNT(*) as c FROM users WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['c'];
            echo $new_today;
            ?>
          </h3>
          <small>New Today</small>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm bg-warning text-white">
        <div class="card-body text-center">
          <i class="fas fa-calendar-week fa-2x mb-2"></i>
          <h3 class="mb-0">
            <?php 
            $new_week = $conn->query("SELECT COUNT(*) as c FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch_assoc()['c'];
            echo $new_week;
            ?>
          </h3>
          <small>This Week</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Customers Table -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
      <div class="d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Customers</h5>
        <div class="input-group" style="width: 300px;">
          <input type="text" class="form-control" id="searchInput" placeholder="Search customers...">
          <button class="btn btn-outline-secondary" type="button">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </div>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0" id="customersTable">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Orders</th>
              <th>Total Spent</th>
              <th>Registered</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $res = $conn->query("SELECT u.*, 
                                 COUNT(o.id) as order_count,
                                 COALESCE(SUM(o.total), 0) as total_spent
                                 FROM users u
                                 LEFT JOIN orders o ON u.id = o.user_id
                                 GROUP BY u.id
                                 ORDER BY u.created_at DESC");
            if($res->num_rows > 0):
              while($user = $res->fetch_assoc()):
            ?>
            <tr>
              <td><strong>#<?php echo $user['id']; ?></strong></td>
              <td>
                <div>
                  <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                  <?php if($user['order_count'] > 0): ?>
                    <span class="badge bg-success badge-sm ms-1">Customer</span>
                  <?php endif; ?>
                </div>
              </td>
              <td><?php echo htmlspecialchars($user['email']); ?></td>
              <td><?php echo isset($user['phone']) && $user['phone'] ? htmlspecialchars($user['phone']) : '<span class="text-muted">-</span>'; ?></td>
              <td>
                <?php if($user['order_count'] > 0): ?>
                  <span class="badge bg-primary"><?php echo $user['order_count']; ?> orders</span>
                <?php else: ?>
                  <span class="text-muted">No orders</span>
                <?php endif; ?>
              </td>
              <td><strong>৳<?php echo number_format($user['total_spent'], 2); ?></strong></td>
              <td><small class="text-muted"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></small></td>
              <td>
                <a href="/gadgetshop/admin/orders.php?user_id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-primary" title="View Orders">
                  <i class="fas fa-shopping-cart"></i>
                </a>
                <button class="btn btn-sm btn-outline-info" onclick="viewCustomer(<?php echo $user['id']; ?>)" title="View Details">
                  <i class="fas fa-eye"></i>
                </button>
              </td>
            </tr>
            <?php 
              endwhile;
            else:
            ?>
            <tr>
              <td colspan="8" class="text-center text-muted py-4">
                <i class="fas fa-users fa-2x mb-2 d-block"></i>
                No customers found
              </td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
  const searchTerm = this.value.toLowerCase();
  const rows = document.querySelectorAll('#customersTable tbody tr');
  
  rows.forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(searchTerm) ? '' : 'none';
  });
});

function viewCustomer(id) {
  alert('Customer details view - Feature coming soon!');
}
</script>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
