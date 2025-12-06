<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/auth_check.php';

// Handle delete
if(isset($_GET['delete'])){
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM products WHERE id=$id");
  header('Location: products.php'); exit;
}

$pageTitle = 'Manage Products - Admin';
include __DIR__ . '/includes/admin_header.php';
include __DIR__ . '/includes/admin_sidebar.php';
?>

<div class="main-content">
  <div class="top-bar">
    <div>
      <h4 class="mb-0"><i class="fas fa-box me-2"></i>Manage Products</h4>
      <small class="text-muted">View and manage all products</small>
    </div>
    <div class="d-flex gap-3 align-items-center">
      <a href="product_add.php" class="btn btn-success btn-sm"><i class="fas fa-plus-circle me-1"></i>Add Product</a>
      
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
            <th>ID</th>
            <th>Image</th>
            <th>Title</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $res = $conn->query("SELECT id, title, price, stock, image, status FROM products ORDER BY id DESC");
          while($p = $res->fetch_assoc()):
          ?>
          <tr>
            <td><?php echo $p['id']; ?></td>
            <td><img src="/gadgetshop/assets/images/<?php echo htmlspecialchars($p['image']); ?>" style="width:50px;height:50px;object-fit:cover;"></td>
            <td><?php echo htmlspecialchars($p['title']); ?></td>
            <td>৳<?php echo number_format($p['price'],2); ?></td>
            <td><?php echo intval($p['stock']); ?></td>
            <td><span class="badge bg-<?php echo $p['status']==='active'?'success':'secondary'; ?>"><?php echo htmlspecialchars($p['status']); ?></span></td>
            <td>
              <div class="d-flex gap-2">
                <a href="product_edit.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary" title="Edit">
                  <i class="fas fa-edit"></i>
                </a>
                <a href="products.php?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?');" title="Delete">
                  <i class="fas fa-trash"></i>
                </a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
