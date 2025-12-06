<?php 
session_start();
require_once 'includes/db.php';
include 'includes/header.php'; 
?>

<!-- Hero Banner Slider -->
<section class="hero-section mb-5">
  <div id="heroCarousel" class="carousel slide" data-mdb-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-mdb-target="#heroCarousel" data-mdb-slide-to="0" class="active"></button>
      <button type="button" data-mdb-target="#heroCarousel" data-mdb-slide-to="1"></button>
      <button type="button" data-mdb-target="#heroCarousel" data-mdb-slide-to="2"></button>
    </div>
    
    <div class="carousel-inner">
      <!-- Slide 1 - Smartphones -->
      <div class="carousel-item active">
        <div class="hero-banner" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); position: relative; overflow: hidden;">
          <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at 20% 50%, rgba(0, 180, 216, 0.1) 0%, transparent 50%), radial-gradient(circle at 80% 80%, rgba(0, 119, 182, 0.1) 0%, transparent 50%);"></div>
          <div class="container" style="position: relative; z-index: 1;">
            <div class="row align-items-center py-5">
              <div class="col-lg-6 order-lg-1 order-2">
                <div class="badge bg-primary mb-3 px-3 py-2"><i class="fas fa-star me-2"></i>New Arrival</div>
                <h1 class="display-3 fw-bold text-white mb-3" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Latest Smartphones</h1>
                <p class="lead text-white-50 mb-4 fs-5">Experience cutting-edge technology with up to 50% OFF + Free Shipping</p>
                <a href="products/list.php?category=1" class="btn btn-primary btn-lg px-5 py-3 shadow-lg" style="border-radius: 50px;">Shop Now <i class="fas fa-arrow-right ms-2"></i></a>
              </div>
              <div class="col-lg-6 order-lg-2 order-1 text-center mb-4 mb-lg-0">
                <img src="https://cdn.pixabay.com/photo/2016/11/29/08/41/apple-1868496_640.jpg" 
                     alt="Latest Smartphones" class="img-fluid" style="max-height: 350px; filter: drop-shadow(0 30px 60px rgba(0,0,0,0.5)); animation: float 3s ease-in-out infinite;">
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Slide 2 - Laptops -->
      <div class="carousel-item">
        <div class="hero-banner" style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 50%, #2c3e50 100%); position: relative; overflow: hidden;">
          <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at 70% 30%, rgba(52, 152, 219, 0.15) 0%, transparent 50%), radial-gradient(circle at 30% 70%, rgba(155, 89, 182, 0.15) 0%, transparent 50%);"></div>
          <div class="container" style="position: relative; z-index: 1;">
            <div class="row align-items-center py-5">
              <div class="col-lg-6 order-lg-1 order-2">
                <div class="badge bg-success mb-3 px-3 py-2"><i class="fas fa-fire me-2"></i>Hot Deal</div>
                <h1 class="display-3 fw-bold text-white mb-3" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Premium Laptops</h1>
                <p class="lead text-white-50 mb-4 fs-5">Power meets performance. Starting from ৳29,999</p>
                <a href="products/list.php?category=2" class="btn btn-success btn-lg px-5 py-3 shadow-lg" style="border-radius: 50px;">Explore Now <i class="fas fa-laptop ms-2"></i></a>
              </div>
              <div class="col-lg-6 order-lg-2 order-1 text-center mb-4 mb-lg-0">
                <img src="https://cdn.pixabay.com/photo/2014/09/24/14/29/macbook-459196_640.jpg" 
                     alt="Premium Laptops" class="img-fluid" style="max-height: 350px; filter: drop-shadow(0 30px 60px rgba(0,0,0,0.5)); animation: float 3s ease-in-out infinite;">
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Slide 3 - Accessories -->
      <div class="carousel-item">
        <div class="hero-banner" style="background: linear-gradient(135deg, #141e30 0%, #243b55 50%, #141e30 100%); position: relative; overflow: hidden;">
          <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at 50% 50%, rgba(236, 240, 241, 0.1) 0%, transparent 50%), radial-gradient(circle at 90% 20%, rgba(52, 152, 219, 0.1) 0%, transparent 50%);"></div>
          <div class="container" style="position: relative; z-index: 1;">
            <div class="row align-items-center py-5">
              <div class="col-lg-6 order-lg-1 order-2">
                <div class="badge bg-warning mb-3 px-3 py-2"><i class="fas fa-gift me-2"></i>Special Offer</div>
                <h1 class="display-3 fw-bold text-white mb-3" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Smart Accessories</h1>
                <p class="lead text-white-50 mb-4 fs-5">Enhance your tech experience. Buy 2 Get 1 Free!</p>
                <a href="products/list.php?category=3" class="btn btn-warning btn-lg px-5 py-3 shadow-lg" style="border-radius: 50px; color: #000;">Shop Accessories <i class="fas fa-headphones ms-2"></i></a>
              </div>
              <div class="col-lg-6 order-lg-2 order-1 text-center mb-4 mb-lg-0">
                <img src="https://cdn.pixabay.com/photo/2018/09/17/14/27/headphones-3683983_640.jpg" 
                     alt="Smart Accessories" class="img-fluid" style="max-height: 350px; filter: drop-shadow(0 30px 60px rgba(0,0,0,0.5)); animation: float 3s ease-in-out infinite;">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <button class="carousel-control-prev" type="button" data-mdb-target="#heroCarousel" data-mdb-slide="prev">
      <span class="carousel-control-prev-icon" style="filter: invert(1);"></span>
    </button>
    <button class="carousel-control-next" type="button" data-mdb-target="#heroCarousel" data-mdb-slide="next">
      <span class="carousel-control-next-icon" style="filter: invert(1);"></span>
    </button>
  </div>
</section>

<!-- Shop by Category Section -->
<section class="category-section py-4">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="fw-bold mb-0">Shop by Category</h4>
      <div class="category-nav-arrows d-none d-md-flex gap-2">
        <button class="btn btn-sm btn-light rounded-circle" onclick="scrollCategories('left')" style="width: 35px; height: 35px;">
          <i class="fas fa-chevron-left"></i>
        </button>
        <button class="btn btn-sm btn-light rounded-circle" onclick="scrollCategories('right')" style="width: 35px; height: 35px;">
          <i class="fas fa-chevron-right"></i>
        </button>
      </div>
    </div>
    
    <div class="category-slider-wrapper position-relative">
      <div class="category-slider d-flex gap-3 overflow-auto pb-2" id="categorySlider">
        <?php
        // Icon and color mapping for categories
        $category_styles = [
          'Laptop' => ['icon' => 'fa-laptop', 'color' => 'primary'],
          'Mobile' => ['icon' => 'fa-mobile-alt', 'color' => 'success'],
          'Smart Watch' => ['icon' => 'fa-clock', 'color' => 'info'],
          'Camera' => ['icon' => 'fa-camera', 'color' => 'warning'],
          'Earbuds' => ['icon' => 'fa-headphones', 'color' => 'danger'],
          'Tablet' => ['icon' => 'fa-tablet-alt', 'color' => 'purple'],
          'PC' => ['icon' => 'fa-desktop', 'color' => 'dark'],
          'Monitor' => ['icon' => 'fa-tv', 'color' => 'secondary'],
        ];
        
        // Gradient colors
        $gradients = [
          'primary' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
          'success' => 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
          'info' => 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
          'warning' => 'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
          'danger' => 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
          'purple' => 'linear-gradient(135deg, #30cfd0 0%, #330867 100%)',
          'dark' => 'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
          'secondary' => 'linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%)'
        ];
        
        // Get categories directly from database
        $categories = $conn->query("SELECT c.id, c.name, COUNT(p.id) as product_count 
                                     FROM categories c 
                                     LEFT JOIN products p ON c.id = p.category_id 
                                     GROUP BY c.id, c.name 
                                     ORDER BY c.name ASC");
        
        if($categories):
          while($cat = $categories->fetch_assoc()):
            $cat_name = $cat['name'];
            $cat_icon = $category_styles[$cat_name]['icon'] ?? 'fa-box';
            $cat_color = $category_styles[$cat_name]['color'] ?? 'primary';
            $cat_gradient = $gradients[$cat_color] ?? $gradients['primary'];
        ?>
        <!-- product list -->
        <a href="products/list.php?category=<?php echo $cat['id']; ?>" class="text-decoration-none flex-shrink-0">
          <div class="category-card-compact position-relative overflow-hidden rounded-3 shadow-sm" 
               style="width: 200px; height: 120px; transition: transform 0.3s ease, box-shadow 0.3s ease; background: <?php echo $cat_gradient; ?>;"
               onmouseover="this.style.transform='translateY(-5px) scale(1.05)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.3)';"
               onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='';">            
            <!-- Content -->
            <div class="h-100 d-flex flex-column justify-content-center align-items-center text-white text-center p-3">
              <i class="fas <?php echo $cat_icon; ?> fa-2x mb-2"></i>
              <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($cat_name); ?></h6>
              <small class="opacity-75"><?php echo $cat['product_count']; ?> items</small>
            </div>
          </div>
        </a>
        <?php endwhile; endif; ?>
      </div>
    </div>
  </div>
</section>

<script>
function scrollCategories(direction) {
  const slider = document.getElementById('categorySlider');
  const scrollAmount = 400;
  if (direction === 'left') {
    slider.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
  } else {
    slider.scrollBy({ left: scrollAmount, behavior: 'smooth' });
  }
}
</script>

<div class="container">

  <!-- Trending Products -->
  <section class="mb-5 mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Trending Products</h2>
      <a href="products/list.php" class="btn btn-outline-primary">View All</a>
    </div>
    <div class="row g-4">
      <?php
      $trending = $conn->query("SELECT id, title, price, image, stock FROM products WHERE status='active' ORDER BY created_at DESC LIMIT 8");
      while ($p = $trending->fetch_assoc()):
      ?>
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="product-card card h-100 border-0 shadow-sm">
          <div class="product-image-wrapper">
            <img src="assets/images/<?php echo htmlspecialchars($p['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['title']); ?>">
            <?php if($p['stock'] < 10 && $p['stock'] > 0): ?>
            <span class="badge bg-warning position-absolute top-0 end-0 m-2">Low Stock</span>
            <?php elseif($p['stock'] == 0): ?>
            <span class="badge bg-danger position-absolute top-0 end-0 m-2">Out of Stock</span>
            <?php endif; ?>
          </div>
          <div class="card-body d-flex flex-column">
            <h6 class="card-title mb-2"><?php echo htmlspecialchars($p['title']); ?></h6>
            <div class="text-warning mb-2">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
              <small class="text-muted ms-1">(4.5)</small>
            </div>
            <p class="card-text mt-auto mb-3">
              <strong class="text-primary fs-5">৳<?php echo number_format($p['price'],2); ?></strong>
            </p>
            <a href="products/detail.php?id=<?php echo $p['id']; ?>" class="btn btn-primary btn-sm w-100">View Details</a>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </section>

  <section class="featured mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Featured Products</h2>
      <a href="products/list.php" class="btn btn-outline-primary">View All</a>
    </div>
    <div class="row">
      <?php
      $res = $conn->query("SELECT id, title, price, image, stock FROM products WHERE status='active' LIMIT 4");
      while ($p = $res->fetch_assoc()):
      ?>
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="card h-100">
          <img src="assets/images/<?php echo htmlspecialchars($p['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['title']); ?>">
          <div class="card-body d-flex flex-column">
            <h6 class="card-title"><?php echo htmlspecialchars($p['title']); ?></h6>
            <div class="text-warning mb-2">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <p class="card-text mt-auto"><strong class="text-primary">৳<?php echo number_format($p['price'],2); ?></strong></p>
            <a href="products/detail.php?id=<?php echo $p['id']; ?>" class="btn btn-primary btn-sm">View Details</a>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="mt-5 mb-5">
    <h2 class="text-center mb-4">What Our Customers Say</h2>
    <div class="row">
      <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-4">
          <div class="text-warning mb-2">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>
          <p class="fst-italic">"Amazing products and fast delivery! Highly recommend GadgetShop."</p>
          <strong>- Rajesh Kumar</strong>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-4">
          <div class="text-warning mb-2">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>
          <p class="fst-italic">"Great customer service and authentic products. Will buy again!"</p>
          <strong>- Priya Sharma</strong>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-4">
          <div class="text-warning mb-2">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
          </div>
          <p class="fst-italic">"Best prices in the market. Very satisfied with my purchase."</p>
          <strong>- Amit Patel</strong>
        </div>
      </div>
    </div>
  </section>

  <!-- Why Choose Us -->
  <section class="mt-5 mb-5">
    <h2 class="text-center mb-4">Why Choose GadgetShop?</h2>
    <div class="row">
      <div class="col-md-3 col-sm-6 mb-3 text-center">
        <div class="p-3">
          <i class="fas fa-shipping-fast fa-3x text-primary mb-3"></i>
          <h5>Fast Shipping</h5>
          <p class="text-muted">Free delivery on orders above ৳2000</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-3 text-center">
        <div class="p-3">
          <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
          <h5>Secure Payments</h5>
          <p class="text-muted">100% secure payment gateway</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-3 text-center">
        <div class="p-3">
          <i class="fas fa-undo fa-3x text-warning mb-3"></i>
          <h5>Easy Returns</h5>
          <p class="text-muted">30-day return policy</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-3 text-center">
        <div class="p-3">
          <i class="fas fa-headset fa-3x text-info mb-3"></i>
          <h5>24/7 Support</h5>
          <p class="text-muted">Dedicated customer service</p>
        </div>
      </div>
    </div>
  </section>
</div>
</main>

<?php include 'includes/footer.php'; ?>
