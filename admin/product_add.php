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
  // Check if category is used by products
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
  // Check if brand is used by products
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

// Handle product addition
if(isset($_POST['add_product'])){
  $title = $_POST['title'];
  $description = $_POST['description'];
  $price = floatval($_POST['price']);
  $stock = intval($_POST['stock']);
  $category_id = intval($_POST['category_id']);
  $brand_id = intval($_POST['brand_id']);
  $status = $_POST['status'];
  
  // New fields
  $warranty = $_POST['warranty'] ?? '1 Year';
  $weight = $_POST['weight'] ?? null;
  $dimensions = $_POST['dimensions'] ?? null;
  $color = $_POST['color'] ?? null;
  $material = $_POST['material'] ?? null;
  $features = $_POST['features'] ?? null;
  $specifications = $_POST['specifications'] ?? null;
  $country_of_origin = $_POST['country_of_origin'] ?? 'India';
  $manufacturer = $_POST['manufacturer'] ?? null;
  $model_number = $_POST['model_number'] ?? null;
  $release_date = $_POST['release_date'] ?? null;
  $discount_percentage = intval($_POST['discount_percentage'] ?? 0);
  $is_featured = isset($_POST['is_featured']) ? 1 : 0;
  $is_new_arrival = isset($_POST['is_new_arrival']) ? 1 : 0;
  $meta_title = $_POST['meta_title'] ?? $title;
  $meta_description = $_POST['meta_description'] ?? $description;
  $meta_keywords = $_POST['meta_keywords'] ?? null;
  
  // Handle main image upload
  $image = 'placeholder.png';
  if(!empty($_FILES['image']['name'])){
    $target_dir = __DIR__ . '/../assets/images/';
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $image = uniqid('prod_') . '.' . $ext;
    $target = $target_dir . $image;
    if(!move_uploaded_file($_FILES['image']['tmp_name'], $target)){
      $error = 'Image upload failed';
    }
  }
  
  if(!$error){
    $stmt = $conn->prepare('INSERT INTO products (title, description, price, stock, image, category_id, brand_id, status, warranty, weight, dimensions, color, material, features, specifications, country_of_origin, manufacturer, model_number, release_date, discount_percentage, is_featured, is_new_arrival, meta_title, meta_description, meta_keywords) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $stmt->bind_param('ssdisiissssssssssssiiisss', $title, $description, $price, $stock, $image, $category_id, $brand_id, $status, $warranty, $weight, $dimensions, $color, $material, $features, $specifications, $country_of_origin, $manufacturer, $model_number, $release_date, $discount_percentage, $is_featured, $is_new_arrival, $meta_title, $meta_description, $meta_keywords);
    if($stmt->execute()){
      $product_id = $conn->insert_id;
      
      // Handle additional images upload
      if(!empty($_FILES['additional_images']['name'][0])){
        $target_dir = __DIR__ . '/../assets/images/';
        $sort_order = 1;
        
        foreach($_FILES['additional_images']['tmp_name'] as $key => $tmp_name){
          if(!empty($_FILES['additional_images']['name'][$key])){
            $ext = pathinfo($_FILES['additional_images']['name'][$key], PATHINFO_EXTENSION);
            $img_name = uniqid('prod_') . '.' . $ext;
            $target = $target_dir . $img_name;
            
            if(move_uploaded_file($tmp_name, $target)){
              $is_primary = ($sort_order == 1) ? 1 : 0;
              $img_stmt = $conn->prepare('INSERT INTO product_images (product_id, image_path, is_primary, sort_order) VALUES (?,?,?,?)');
              $img_stmt->bind_param('isii', $product_id, $img_name, $is_primary, $sort_order);
              $img_stmt->execute();
              $sort_order++;
            }
          }
        }
      }
      
      $success = 'Product added successfully!';
    } else {
      $error = 'Failed to add product';
    }
  }
}

$pageTitle = 'Add Product - Admin';
include __DIR__ . '/includes/admin_header.php';
include __DIR__ . '/includes/admin_sidebar.php';
?>

<div class="main-content">
  <div class="top-bar">
    <div>
      <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Product</h4>
      <small class="text-muted">Create a new product listing</small>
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
    <!-- Add Product Form -->
    <div class="col-lg-12">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0"><i class="fas fa-box me-2"></i>Product Information</h5>
        </div>
        <div class="card-body">
          <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label fw-bold">Product Title *</label>
              <input name="title" class="form-control" placeholder="Enter product name" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold">Description</label>
              <textarea name="description" class="form-control" rows="4" placeholder="Product description"></textarea>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Price (৳) *</label>
                <input name="price" type="number" step="0.01" class="form-control" placeholder="0.00" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Stock Quantity *</label>
                <input name="stock" type="number" class="form-control" placeholder="0" required>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Category *</label>
                <select name="category_id" class="form-control" required>
                  <option value="">-- Select Category --</option>
                  <?php
                  $cats = $conn->query("SELECT id, name FROM categories ORDER BY name");
                  while($c = $cats->fetch_assoc()):
                  ?>
                  <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Brand *</label>
                <select name="brand_id" class="form-control" required>
                  <option value="">-- Select Brand --</option>
                  <?php
                  $brands = $conn->query("SELECT id, name FROM brands ORDER BY name");
                  while($b = $brands->fetch_assoc()):
                  ?>
                  <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['name']); ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Main Product Image</label>
                <input name="image" type="file" accept="image/*" class="form-control">
                <small class="text-muted">Recommended: 500x500px</small>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-control">
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold">Additional Images (Gallery)</label>
              <input name="additional_images[]" type="file" accept="image/*" class="form-control" multiple>
              <small class="text-muted">Select multiple images for product gallery slider (hold Ctrl/Cmd to select multiple)</small>
            </div>

            <hr class="my-4">
            <h6 class="text-primary mb-3"><i class="fas fa-info-circle me-2"></i>Additional Details</h6>

            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label">Model Number</label>
                <input name="model_number" class="form-control" placeholder="e.g., SM-A145F">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Color</label>
                <input name="color" class="form-control" placeholder="e.g., Black, White">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Material</label>
                <input name="material" class="form-control" placeholder="e.g., Plastic, Metal">
              </div>
            </div>

            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label">Weight</label>
                <input name="weight" class="form-control" placeholder="e.g., 185g">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Dimensions</label>
                <input name="dimensions" class="form-control" placeholder="e.g., 165 x 76 x 8mm">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Warranty</label>
                <input name="warranty" class="form-control" value="1 Year" placeholder="e.g., 1 Year">
              </div>
            </div>

            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label">Manufacturer</label>
                <input name="manufacturer" class="form-control" placeholder="e.g., Samsung India">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Country of Origin</label>
                <input name="country_of_origin" class="form-control" value="India" placeholder="e.g., India">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Release Date</label>
                <input name="release_date" type="date" class="form-control">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Key Features (one per line)</label>
              <textarea name="features" class="form-control" rows="4" placeholder="e.g.,&#10;6.5 inch Display&#10;4GB RAM&#10;128GB Storage&#10;5000mAh Battery"></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Technical Specifications</label>
              <textarea name="specifications" class="form-control" rows="4" placeholder="Detailed technical specifications"></textarea>
            </div>

            <hr class="my-4">
            <h6 class="text-primary mb-3"><i class="fas fa-tag me-2"></i>Pricing & Promotion</h6>

            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label">Discount Percentage</label>
                <input name="discount_percentage" type="number" min="0" max="100" class="form-control" value="0" placeholder="0-100">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label d-block">Featured Product</label>
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured">
                  <label class="form-check-label" for="is_featured">Mark as Featured</label>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label d-block">New Arrival</label>
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="is_new_arrival" id="is_new_arrival">
                  <label class="form-check-label" for="is_new_arrival">Mark as New Arrival</label>
                </div>
              </div>
            </div>

            <hr class="my-4">
            <h6 class="text-primary mb-3"><i class="fas fa-search me-2"></i>SEO Information</h6>

            <div class="mb-3">
              <label class="form-label">Meta Title</label>
              <input name="meta_title" class="form-control" placeholder="Leave blank to use product title">
            </div>

            <div class="mb-3">
              <label class="form-label">Meta Description</label>
              <textarea name="meta_description" class="form-control" rows="2" placeholder="Leave blank to use product description"></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Meta Keywords</label>
              <input name="meta_keywords" class="form-control" placeholder="keyword1, keyword2, keyword3">
            </div>

            <button type="submit" name="add_product" class="btn btn-success btn-lg w-100">
              <i class="fas fa-plus-circle me-2"></i>Add Product
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
