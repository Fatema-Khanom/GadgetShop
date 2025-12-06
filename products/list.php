<?php
require_once __DIR__ . '/../includes/db.php';
session_start();
$pageTitle = 'Products - GadgetShop';
include __DIR__ . '/../includes/header.php';

// Get filters
$q = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
$category = isset($_GET['category']) ? intval($_GET['category']) : 0;
$brand = isset($_GET['brand']) ? intval($_GET['brand']) : 0;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
?>

<main class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-th-large me-2"></i>All Products</h2>
    <form method="get" class="d-flex">
      <input name="q" class="form-control me-2" placeholder="Search products" value="<?php echo htmlspecialchars($q); ?>" style="min-width:250px;">
      <button class="btn btn-primary"><i class="fas fa-search"></i></button>
    </form>
  </div>

  <div class="row">
    <!-- Filters Sidebar -->
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="mb-3"><i class="fas fa-filter me-2"></i>Filters</h5>
          
          <form method="get" id="filterForm">
            <?php if($q): ?><input type="hidden" name="q" value="<?php echo htmlspecialchars($q); ?>"><?php endif; ?>
            
            <div class="mb-3">
              <label class="form-label fw-bold">Category</label>
              <select name="category" class="form-select" onchange="this.form.submit()">
                <option value="">All Categories</option>
                <?php
                $cats = $conn->query("SELECT id, name FROM categories");
                while($c = $cats->fetch_assoc()):
                ?>
                <option value="<?php echo $c['id']; ?>" <?php if($category==$c['id']) echo 'selected'; ?>><?php echo htmlspecialchars($c['name']); ?></option>
                <?php endwhile; ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold">Sort By</label>
              <select name="sort" class="form-select" onchange="this.form.submit()">
                <option value="newest" <?php if($sort==='newest') echo 'selected'; ?>>Newest First</option>
                <option value="price_low" <?php if($sort==='price_low') echo 'selected'; ?>>Price: Low to High</option>
                <option value="price_high" <?php if($sort==='price_high') echo 'selected'; ?>>Price: High to Low</option>
                <option value="popular" <?php if($sort==='popular') echo 'selected'; ?>>Most Popular</option>
              </select>
            </div>

            <a href="list.php" class="btn btn-outline-secondary btn-sm w-100">Clear Filters</a>
          </form>
        </div>
      </div>
    </div>

    <!-- Product Grid -->
    <div class="col-md-9">
      <div class="row">
        <?php
        $sql = "SELECT id, title, price, image, stock FROM products WHERE status='active'";
        if($q) $sql .= " AND title LIKE '%".$q."%'";
        if($category) $sql .= " AND category_id=$category";
        if($brand) $sql .= " AND brand_id=$brand";
        
        // Sorting
        switch($sort){
          case 'price_low': $sql .= " ORDER BY price ASC"; break;
          case 'price_high': $sql .= " ORDER BY price DESC"; break;
          case 'popular': $sql .= " ORDER BY stock DESC"; break;
          default: $sql .= " ORDER BY id DESC";
        }
        
        $res = $conn->query($sql);
        $count = $res->num_rows;
        
        if($count === 0):
        ?>
        <div class="col-12">
          <div class="alert alert-info">No products found. Try adjusting your filters.</div>
        </div>
        <?php else: ?>
        
        <div class="col-12 mb-3">
          <small class="text-muted">Showing <?php echo $count; ?> product(s)</small>
        </div>
        
        <?php while ($p = $res->fetch_assoc()): ?>
        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
          <div class="card h-100">
            <div class="position-relative">
              <img src="/gadgetshop/assets/images/<?php echo htmlspecialchars($p['image']); ?>" 
                   class="card-img-top" 
                   alt="<?php echo htmlspecialchars($p['title']); ?>">
              <?php if($p['stock'] < 5 && $p['stock'] > 0): ?>
              <span class="badge bg-warning position-absolute top-0 end-0 m-2">Low Stock</span>
              <?php elseif($p['stock'] === 0): ?>
              <span class="badge bg-danger position-absolute top-0 end-0 m-2">Out of Stock</span>
              <?php endif; ?>
            </div>
            <div class="card-body d-flex flex-column">
              <h6 class="card-title"><?php echo htmlspecialchars($p['title']); ?></h6>
              <div class="text-warning mb-2">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
              </div>
              <p class="mb-2"><strong class="text-primary">৳<?php echo number_format($p['price'],2); ?></strong></p>
              <div class="mt-auto">
                <a href="detail.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary w-100">View Details</a>
              </div>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
