<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/auth_check.php';

$error = '';
$success = '';

// Handle new category addition
if(isset($_POST['add_category'])){
  $cat_name = trim($_POST['new_category_name']);
  $cat_desc = trim($_POST['new_category_description']);
  if($cat_name){
    $stmt = $conn->prepare('INSERT INTO categories (name, description) VALUES (?,?)');
    $stmt->bind_param('ss', $cat_name, $cat_desc);
    if($stmt->execute()){
      $success = 'Category added successfully!';
    } else {
      $error = 'Failed to add category';
    }
  }
}

// Handle new brand addition
if(isset($_POST['add_brand'])){
  $brand_name = trim($_POST['new_brand_name']);
  if($brand_name){
    $stmt = $conn->prepare('INSERT INTO brands (name) VALUES (?)');
    $stmt->bind_param('s', $brand_name);
    if($stmt->execute()){
      $success = 'Brand added successfully!';
    } else {
      $error = 'Failed to add brand';
    }
  }
}

// Handle category deletion
if(isset($_POST['delete_category'])){
  $cat_id = intval($_POST['category_id']);
  $check = $conn->query("SELECT COUNT(*) as cnt FROM products WHERE category_id=$cat_id");
  $row = $check->fetch_assoc();
  if($row['cnt'] > 0){
    $error = 'Cannot delete category: ' . $row['cnt'] . ' product(s) are using it';
  } else {
    if($conn->query("DELETE FROM categories WHERE id=$cat_id")){
      $success = 'Category deleted successfully!';
    } else {
      $error = 'Failed to delete category';
    }
  }
}

// Handle brand deletion
if(isset($_POST['delete_brand'])){
  $brand_id = intval($_POST['brand_id']);
  $check = $conn->query("SELECT COUNT(*) as cnt FROM products WHERE brand_id=$brand_id");
  $row = $check->fetch_assoc();
  if($row['cnt'] > 0){
    $error = 'Cannot delete brand: ' . $row['cnt'] . ' product(s) are using it';
  } else {
    if($conn->query("DELETE FROM brands WHERE id=$brand_id")){
      $success = 'Brand deleted successfully!';
    } else {
      $error = 'Failed to delete brand';
    }
  }
}

$pageTitle = 'Manage Categories & Brands - Admin';
include __DIR__ . '/includes/admin_header.php';
include __DIR__ . '/includes/admin_sidebar.php';
?>

<div class="main-content">
  <div class="top-bar">
    <div>
      <h4 class="mb-0"><i class="fas fa-tags me-2"></i>Categories & Brands</h4>
      <small class="text-muted">Manage product categories and brands</small>
    </div>
    <div class="d-flex gap-3 align-items-center">
      <a href="products.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back to Products</a>
      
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

  <?php if($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
  <?php if($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

  <div class="row">
    <!-- Categories Section -->
    <div class="col-lg-6">
      <div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
        <div class="card-body p-4">
          <h5 class="mb-4"><i class="fas fa-folder text-primary me-2"></i>Categories</h5>
          
          <form method="post" class="mb-4 pb-4 border-bottom">
            <h6 class="mb-3">Add New Category</h6>
            <div class="mb-3">
              <input name="new_category_name" class="form-control" placeholder="Category name" required style="border-radius: 6px;">
            </div>
            <div class="mb-3">
              <textarea name="new_category_description" class="form-control" rows="2" placeholder="Description (optional)" style="border-radius: 6px;"></textarea>
            </div>
            <button type="submit" name="add_category" class="btn btn-primary" style="border-radius: 6px;">
              <i class="fas fa-plus me-2"></i>Add Category
            </button>
          </form>

          <div>
            <h6 class="mb-3">Delete Category</h6>
            <form method="post" onsubmit="return confirm('Delete this category?');">
              <div class="mb-3">
                <select name="category_id" class="form-select" required style="border-radius: 6px;">
                  <option value="">Select category to delete...</option>
                  <?php
                  $cats = $conn->query("SELECT id, name FROM categories ORDER BY name");
                  while($c = $cats->fetch_assoc()):
                  ?>
                  <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
              <button type="submit" name="delete_category" class="btn btn-outline-danger" style="border-radius: 6px;">
                <i class="fas fa-trash me-2"></i>Delete Category
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Brands Section -->
    <div class="col-lg-6">
      <div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
        <div class="card-body p-4">
          <h5 class="mb-4"><i class="fas fa-tag text-danger me-2"></i>Brands</h5>
          
          <form method="post" class="mb-4 pb-4 border-bottom">
            <h6 class="mb-3">Add New Brand</h6>
            <div class="mb-3">
              <input name="new_brand_name" class="form-control" placeholder="Brand name" required style="border-radius: 6px;">
            </div>
            <button type="submit" name="add_brand" class="btn btn-primary" style="border-radius: 6px;">
              <i class="fas fa-plus me-2"></i>Add Brand
            </button>
          </form>

          <div>
            <h6 class="mb-3">Delete Brand</h6>
            <form method="post" onsubmit="return confirm('Delete this brand?');">
              <div class="mb-3">
                <select name="brand_id" class="form-select" required style="border-radius: 6px;">
                  <option value="">Select brand to delete...</option>
                  <?php
                  $brands = $conn->query("SELECT id, name FROM brands ORDER BY name");
                  while($b = $brands->fetch_assoc()):
                  ?>
                  <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['name']); ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
              <button type="submit" name="delete_brand" class="btn btn-outline-danger" style="border-radius: 6px;">
                <i class="fas fa-trash me-2"></i>Delete Brand
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
