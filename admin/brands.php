<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/auth_check.php';

$success = '';
$error = '';

// Handle delete
if(isset($_GET['delete'])){
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM brands WHERE id=$id");
  $success = 'Brand deleted successfully!';
}

// Handle add/edit
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = trim($_POST['name']);
  $description = trim($_POST['description']);
  
  if(isset($_POST['id']) && $_POST['id']){
    // Update
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("UPDATE brands SET name=?, description=? WHERE id=?");
    $stmt->bind_param('ssi', $name, $description, $id);
    if($stmt->execute()){
      $success = 'Brand updated successfully!';
    } else {
      $error = 'Failed to update brand';
    }
  } else {
    // Insert
    $stmt = $conn->prepare("INSERT INTO brands (name, description) VALUES (?, ?)");
    $stmt->bind_param('ss', $name, $description);
    if($stmt->execute()){
      $success = 'Brand added successfully!';
    } else {
      $error = 'Failed to add brand';
    }
  }
}

// Get edit data
$edit_brand = null;
if(isset($_GET['edit'])){
  $id = intval($_GET['edit']);
  $res = $conn->query("SELECT * FROM brands WHERE id=$id");
  $edit_brand = $res->fetch_assoc();
}

$pageTitle = 'Manage Brands - Admin';
include __DIR__ . '/includes/admin_header.php';
include __DIR__ . '/includes/admin_sidebar.php';
?>

<div class="main-content">
  <div class="top-bar">
    <div>
      <h4 class="mb-0"><i class="fas fa-copyright me-2"></i>Manage Brands</h4>
      <small class="text-muted">Organize products by brand manufacturers</small>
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

  <?php if($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?><button type="button" class="btn-close" data-mdb-dismiss="alert"></button></div><?php endif; ?>
  <?php if($error): ?><div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?><button type="button" class="btn-close" data-mdb-dismiss="alert"></button></div><?php endif; ?>

  <div class="row g-3">
    <!-- Add/Edit Form -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white">
          <h5 class="mb-0"><i class="fas fa-<?php echo $edit_brand ? 'edit' : 'plus-circle'; ?> me-2"></i><?php echo $edit_brand ? 'Edit Brand' : 'Add New Brand'; ?></h5>
        </div>
        <div class="card-body">
          <form method="post">
            <?php if($edit_brand): ?>
              <input type="hidden" name="id" value="<?php echo $edit_brand['id']; ?>">
            <?php endif; ?>
            
            <div class="mb-3">
              <label class="form-label">Brand Name *</label>
              <input type="text" name="name" class="form-control" value="<?php echo $edit_brand ? htmlspecialchars($edit_brand['name']) : ''; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="3"><?php echo $edit_brand ? htmlspecialchars($edit_brand['description']) : ''; ?></textarea>
            </div>

            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-1"></i><?php echo $edit_brand ? 'Update Brand' : 'Add Brand'; ?>
              </button>
              <?php if($edit_brand): ?>
                <a href="brands.php" class="btn btn-outline-secondary">Cancel</a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Brands List -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
          <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Brands</h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Description</th>
                  <th>Products</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $res = $conn->query("SELECT b.*, COUNT(p.id) as product_count 
                                     FROM brands b 
                                     LEFT JOIN products p ON b.id = p.brand_id 
                                     GROUP BY b.id 
                                     ORDER BY b.name ASC");
                if($res->num_rows > 0):
                  while($brand = $res->fetch_assoc()):
                ?>
                <tr>
                  <td><strong>#<?php echo $brand['id']; ?></strong></td>
                  <td><strong><?php echo htmlspecialchars($brand['name']); ?></strong></td>
                  <td><small class="text-muted"><?php echo $brand['description'] ? htmlspecialchars(substr($brand['description'], 0, 50)) : '-'; ?></small></td>
                  <td><span class="badge bg-info"><?php echo $brand['product_count']; ?> products</span></td>
                  <td>
                    <a href="brands.php?edit=<?php echo $brand['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="brands.php?delete=<?php echo $brand['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this brand?')" title="Delete">
                      <i class="fas fa-trash"></i>
                    </a>
                  </td>
                </tr>
                <?php 
                  endwhile;
                else:
                ?>
                <tr>
                  <td colspan="5" class="text-center text-muted py-4">
                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                    No brands found. Add your first brand!
                  </td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
