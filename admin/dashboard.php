<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/auth_check.php';
$pageTitle = 'Admin Dashboard - GadgetShop';

// Fetch statistics
$stats = [
  'total_products' => $conn->query('SELECT COUNT(*) as c FROM products')->fetch_assoc()['c'],
  'active_products' => $conn->query("SELECT COUNT(*) as c FROM products WHERE status='active'")->fetch_assoc()['c'],
  'total_orders' => $conn->query('SELECT COUNT(*) as c FROM orders')->fetch_assoc()['c'],
  'pending_orders' => $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='Pending'")->fetch_assoc()['c'],
  'total_users' => $conn->query('SELECT COUNT(*) as c FROM users')->fetch_assoc()['c'],
  'total_revenue' => $conn->query('SELECT SUM(total) as t FROM orders')->fetch_assoc()['t'] ?? 0,
  'today_revenue' => $conn->query("SELECT SUM(total) as t FROM orders WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['t'] ?? 0,
  'month_revenue' => $conn->query("SELECT SUM(total) as t FROM orders WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())")->fetch_assoc()['t'] ?? 0,
];

// Recent orders
$recent_orders = $conn->query("SELECT o.*, u.name as user_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");

// Low stock products
$low_stock = $conn->query("SELECT id, title, stock FROM products WHERE stock < 10 AND status='active' ORDER BY stock ASC LIMIT 5");

// Top selling products (mock data - would need order_items join in production)
$top_products = $conn->query("SELECT id, title, price, stock FROM products WHERE status='active' ORDER BY stock DESC LIMIT 5");

include __DIR__ . '/includes/admin_header.php';
include __DIR__ . '/includes/admin_sidebar.php';
?>

<!-- Main Content Area -->
<div class="main-content">
  <!-- Top Bar -->
  <div class="top-bar">
    <div>
      <h4 class="mb-0"><i class="fas fa-chart-line me-2"></i>Dashboard</h4>
      <small class="text-muted">Monitor your store performance</small>
    </div>
    <div class="d-flex gap-3 align-items-center">
      <span class="text-muted small"><i class="far fa-clock me-1"></i><?php echo date('M d, Y h:i A'); ?></span>
      
      <!-- Admin Profile Navbar -->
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

  <!-- Stats Cards Row 1 -->
  <div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
      <div class="card border-0 shadow-sm stat-card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1 small">Total Revenue</p>
              <h3 class="mb-0 fw-bold">৳<?php echo number_format($stats['total_revenue'], 0); ?></h3>
              <small class="text-success"><i class="fas fa-arrow-up me-1"></i>All time</small>
            </div>
            <div class="stat-icon bg-primary bg-gradient">
              <i class="fas fa-dollar-sign"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6">
      <div class="card border-0 shadow-sm stat-card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1 small">Total Orders</p>
              <h3 class="mb-0 fw-bold"><?php echo $stats['total_orders']; ?></h3>
              <small class="text-warning"><i class="fas fa-clock me-1"></i><?php echo $stats['pending_orders']; ?> pending</small>
            </div>
            <div class="stat-icon bg-success bg-gradient">
              <i class="fas fa-shopping-cart"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6">
      <div class="card border-0 shadow-sm stat-card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1 small">Products</p>
              <h3 class="mb-0 fw-bold"><?php echo $stats['total_products']; ?></h3>
              <small class="text-info"><i class="fas fa-check-circle me-1"></i><?php echo $stats['active_products']; ?> active</small>
            </div>
            <div class="stat-icon bg-info bg-gradient">
              <i class="fas fa-box"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6">
      <div class="card border-0 shadow-sm stat-card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1 small">Customers</p>
              <h3 class="mb-0 fw-bold"><?php echo $stats['total_users']; ?></h3>
              <small class="text-muted"><i class="fas fa-users me-1"></i>Registered</small>
            </div>
            <div class="stat-icon bg-warning bg-gradient">
              <i class="fas fa-users"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Stats Cards Row 2 - Revenue Breakdown -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body text-center py-4">
          <i class="fas fa-calendar-day fa-2x text-primary mb-3"></i>
          <h5 class="mb-2">Today's Revenue</h5>
          <h3 class="text-primary mb-0">৳<?php echo number_format($stats['today_revenue'], 0); ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body text-center py-4">
          <i class="fas fa-calendar-alt fa-2x text-success mb-3"></i>
          <h5 class="mb-2">This Month</h5>
          <h3 class="text-success mb-0">৳<?php echo number_format($stats['month_revenue'], 0); ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body text-center py-4">
          <i class="fas fa-percentage fa-2x text-info mb-3"></i>
          <h5 class="mb-2">Average Order</h5>
          <h3 class="text-info mb-0">৳<?php echo $stats['total_orders'] > 0 ? number_format($stats['total_revenue'] / $stats['total_orders'], 0) : 0; ?></h3>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <!-- Recent Orders -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list-alt me-2"></i>Recent Orders</h5>
            <a href="orders.php" class="btn btn-sm btn-outline-primary">View All</a>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th>Order ID</th>
                  <th>Customer</th>
                  <th>Amount</th>
                  <th>Status</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                <?php if($recent_orders->num_rows > 0): ?>
                  <?php while($order = $recent_orders->fetch_assoc()): 
                    $badge_class = match($order['status']) {
                      'Delivered' => 'success',
                      'Shipped' => 'info',
                      'Packed' => 'warning',
                      'Cancelled' => 'danger',
                      default => 'secondary'
                    };
                  ?>
                  <tr>
                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                    <td><?php echo $order['user_name'] ? htmlspecialchars($order['user_name']) : '<em>Guest</em>'; ?></td>
                    <td><strong>৳<?php echo number_format($order['total'], 2); ?></strong></td>
                    <td><span class="badge bg-<?php echo $badge_class; ?>"><?php echo $order['status']; ?></span></td>
                    <td><small class="text-muted"><?php echo date('M d, H:i', strtotime($order['created_at'])); ?></small></td>
                  </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr><td colspan="5" class="text-center text-muted py-4">No orders yet</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
          <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
        </div>
        <div class="card-body">
          <div class="d-grid gap-2">
            <a href="product_add.php" class="btn btn-primary">
              <i class="fas fa-plus-circle me-2"></i>Add New Product
            </a>
            <a href="products.php" class="btn btn-outline-primary">
              <i class="fas fa-box me-2"></i>Manage Products
            </a>
            <a href="orders.php" class="btn btn-outline-success">
              <i class="fas fa-shopping-cart me-2"></i>View Orders
            </a>
            <a href="settings.php" class="btn btn-outline-secondary">
              <i class="fas fa-cog me-2"></i>Settings
            </a>
          </div>
        </div>
      </div>

      <!-- Low Stock Alert -->
      <div class="card border-0 shadow-sm mt-3">
        <div class="card-header bg-white border-0 py-3">
          <h5 class="mb-0 text-warning"><i class="fas fa-exclamation-triangle me-2"></i>Low Stock Alert</h5>
        </div>
        <div class="card-body p-0">
          <div class="list-group list-group-flush">
            <?php if($low_stock->num_rows > 0): ?>
              <?php while($product = $low_stock->fetch_assoc()): ?>
              <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                  <small class="d-block text-truncate" style="max-width:200px;"><?php echo htmlspecialchars($product['title']); ?></small>
                </div>
                <span class="badge bg-<?php echo $product['stock'] < 5 ? 'danger' : 'warning'; ?> rounded-pill"><?php echo $product['stock']; ?> left</span>
              </div>
              <?php endwhile; ?>
            <?php else: ?>
              <div class="list-group-item text-center text-muted">All products in stock</div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Top Products -->
  <div class="row g-3">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
          <h5 class="mb-0"><i class="fas fa-star me-2"></i>Top Products</h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th>Product</th>
                  <th>Price</th>
                  <th>Stock</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php while($product = $top_products->fetch_assoc()): ?>
                <tr>
                  <td><strong><?php echo htmlspecialchars($product['title']); ?></strong></td>
                  <td>৳<?php echo number_format($product['price'], 2); ?></td>
                  <td><span class="badge bg-<?php echo $product['stock'] > 10 ? 'success' : 'warning'; ?>"><?php echo $product['stock']; ?> units</span></td>
                  <td><span class="badge bg-success">Active</span></td>
                  <td>
                    <a href="product_edit.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary">
                      <i class="fas fa-edit"></i>
                    </a>
                  </td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
</div>

<style>
.stat-card {
  transition: transform 0.2s;
  border-left: 4px solid transparent;
}
.stat-card:hover {
  transform: translateY(-5px);
}
.stat-icon {
  width: 60px;
  height: 60px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 24px;
}
.card-header {
  font-weight: 600;
}
.table td, .table th {
  vertical-align: middle;
}
</style>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
