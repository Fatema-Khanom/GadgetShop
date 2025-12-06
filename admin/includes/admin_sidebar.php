<?php
// Get current page for active state
$current_page = basename($_SERVER['PHP_SELF']);

// Fetch pending orders count for badge
$pending_orders_count = 0;
if (isset($conn)) {
  $pending_result = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='Pending'");
  if ($pending_result) {
    $pending_orders_count = $pending_result->fetch_assoc()['c'];
  }
}
?>

<!-- Admin Sidebar -->
<div class="admin-sidebar">
  <!-- Brand -->
  <div class="sidebar-brand">
    <h4><i class="fas fa-store me-2"></i>GadgetShop</h4>
    <small>Admin Panel v1.0</small>
  </div>
  
  <!-- Navigation -->
  <nav class="sidebar-nav">
    <div class="nav-section-title">Main Menu</div>
    <a href="/gadgetshop/admin/dashboard.php" class="sidebar-nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
      <i class="fas fa-chart-line"></i>
      <span>Dashboard</span>
    </a>
    
    <div class="nav-section-title">Products</div>
    <a href="/gadgetshop/admin/products.php" class="sidebar-nav-link <?php echo $current_page == 'products.php' ? 'active' : ''; ?>">
      <i class="fas fa-box"></i>
      <span>All Products</span>
    </a>
    <a href="/gadgetshop/admin/product_add.php" class="sidebar-nav-link <?php echo $current_page == 'product_add.php' ? 'active' : ''; ?>">
      <i class="fas fa-plus-circle"></i>
      <span>Add Product</span>
    </a>
    <a href="/gadgetshop/admin/manage_categories_brands.php" class="sidebar-nav-link <?php echo $current_page == 'manage_categories_brands.php' ? 'active' : ''; ?>">
      <i class="fas fa-tags"></i>
      <span>Categories & Brands</span>
    </a>
    
    <div class="nav-section-title">Sales</div>
    <a href="/gadgetshop/admin/orders.php" class="sidebar-nav-link <?php echo $current_page == 'orders.php' ? 'active' : ''; ?>">
      <i class="fas fa-shopping-cart"></i>
      <span>Orders</span>
      <?php if($pending_orders_count > 0): ?>
        <span class="badge bg-warning text-dark badge-notify"><?php echo $pending_orders_count; ?></span>
      <?php endif; ?>
    </a>
    <a href="/gadgetshop/admin/customers.php" class="sidebar-nav-link <?php echo $current_page == 'customers.php' ? 'active' : ''; ?>">
      <i class="fas fa-users"></i>
      <span>Customers</span>
    </a>
    
    <div class="nav-section-title">Configuration</div>
    <a href="/gadgetshop/admin/settings.php" class="sidebar-nav-link <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
      <i class="fas fa-cog"></i>
      <span>Settings</span>
    </a>
    <a href="/gadgetshop/admin/admins.php" class="sidebar-nav-link <?php echo $current_page == 'admins.php' ? 'active' : ''; ?>">
      <i class="fas fa-user-shield"></i>
      <span>Admin Users</span>
    </a>
    
    <div class="nav-section-title">Other</div>
    <a href="/gadgetshop/" class="sidebar-nav-link" target="_blank">
      <i class="fas fa-external-link-alt"></i>
      <span>View Store</span>
    </a>
    <a href="/gadgetshop/admin/logout.php" class="sidebar-nav-link">
      <i class="fas fa-sign-out-alt"></i>
      <span>Logout</span>
    </a>
  </nav>
</div>
