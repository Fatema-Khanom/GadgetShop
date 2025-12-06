<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/auth_check.php';

$success = '';
$error = '';

// Handle delete
if(isset($_GET['delete'])){
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM categories WHERE id=$id");
  $success = 'Category deleted successfully!';
}

// Handle add/edit
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = trim($_POST['name']);
  $description = trim($_POST['description']);
  
  if(isset($_POST['id']) && $_POST['id']){
    // Update
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
    $stmt->bind_param('ssi', $name, $description, $id);
    if($stmt->execute()){
      $success = 'Category updated successfully!';
    } else {
      $error = 'Failed to update category';
    }
  } else {
    // Insert
    $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
    $stmt->bind_param('ss', $name, $description);
    if($stmt->execute()){
      $success = 'Category added successfully!';
    } else {
      $error = 'Failed to add category';
    }
  }
}

// Get edit data
$edit_category = null;
if(isset($_GET['edit'])){
  $id = intval($_GET['edit']);
  $res = $conn->query("SELECT * FROM categories WHERE id=$id");
  $edit_category = $res->fetch_assoc();
}

$pageTitle = 'Manage Categories - Admin';
include __DIR__ . '/includes/admin_header.php';
include __DIR__ . '/includes/admin_sidebar.php';
?>

<div class="main-content">
  <div class="top-bar">
    <div>
      <h4 class="mb-0"><i class="fas fa-tags me-2"></i>Manage Categories</h4>
      <small class="text-muted">Organize your products by categories</small>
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
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0"><i class="fas fa-<?php echo $edit_category ? 'edit' : 'plus-circle'; ?> me-2"></i><?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?></h5>
        </div>
        <div class="card-body">
          <form method="post">
            <?php if($edit_category): ?>
              <input type="hidden" name="id" value="<?php echo $edit_category['id']; ?>">
            <?php endif; ?>
            
            <div class="mb-3">
              <label class="form-label">Category Name *</label>
              <input type="text" name="name" class="form-control" value="<?php echo $edit_category ? htmlspecialchars($edit_category['name']) : ''; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="3"><?php echo $edit_category ? htmlspecialchars($edit_category['description']) : ''; ?></textarea>
            </div>

            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i><?php echo $edit_category ? 'Update Category' : 'Add Category'; ?>
              </button>
              <?php if($edit_category): ?>
                <a href="categories.php" class="btn btn-outline-secondary">Cancel</a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Categories List -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
          <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Categories</h5>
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
                $res = $conn->query("SELECT c.*, COUNT(p.id) as product_count 
                                     FROM categories c 
                                     LEFT JOIN products p ON c.id = p.category_id 
                                     GROUP BY c.id 
                                     ORDER BY c.name ASC");
                if($res->num_rows > 0):
                  while($cat = $res->fetch_assoc()):
                ?>
                <tr>
                  <td><strong>#<?php echo $cat['id']; ?></strong></td>
                  <td><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                  <td><small class="text-muted"><?php echo $cat['description'] ? htmlspecialchars(substr($cat['description'], 0, 50)) : '-'; ?></small></td>
                  <td><span class="badge bg-info"><?php echo $cat['product_count']; ?> products</span></td>
                  <td>
                    <a href="categories.php?edit=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="categories.php?delete=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this category?')" title="Delete">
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
                    No categories found. Add your first category!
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
