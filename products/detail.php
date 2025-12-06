<?php
require_once __DIR__ . '/../includes/db.php';
session_start();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$res = $conn->query("SELECT p.*, c.name as category_name, b.name as brand_name 
                      FROM products p 
                      LEFT JOIN categories c ON p.category_id = c.id 
                      LEFT JOIN brands b ON p.brand_id = b.id 
                      WHERE p.id=$id LIMIT 1");
$product = $res->fetch_assoc();
$pageTitle = $product ? $product['title'] . ' - GadgetShop' : 'Product';
include __DIR__ . '/../includes/header.php';
?>

<main class="container mt-4 mb-5">
  <?php if(!$product): ?>
  <div class="alert alert-warning">Product not found.</div>
  <?php else: ?>
  
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/gadgetshop/">Home</a></li>
      <li class="breadcrumb-item"><a href="/gadgetshop/products/list.php">Products</a></li>
      <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['title']); ?></li>
    </ol>
  </nav>

  <div class="row">
    <!-- Product Image Carousel -->
    <div class="col-md-6 mb-4">
      <div class="product-image-carousel">
        <?php
        // Get all product images from database
        $product_images = [];
        $images_query = $conn->query("SELECT image_path FROM product_images WHERE product_id={$product['id']} ORDER BY sort_order ASC");
        
        if($images_query) {
          while($img = $images_query->fetch_assoc()) {
            $product_images[] = $img['image_path'];
          }
        }
        
        // If no additional images, use main image
        if(empty($product_images)) {
          $product_images = [$product['image']];
        }
        ?>
        <div id="productCarousel" class="carousel slide shadow-sm rounded overflow-hidden" data-mdb-ride="carousel">
          <div class="carousel-inner">
            <?php foreach($product_images as $index => $img_path): ?>
            <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
              <img src="/gadgetshop/assets/images/<?php echo htmlspecialchars($img_path); ?>" 
                   class="d-block w-100" 
                   alt="<?php echo htmlspecialchars($product['title']); ?>"
                   style="height:450px; object-fit:cover;">
            </div>
            <?php endforeach; ?>
          </div>
          <?php if(count($product_images) > 1): ?>
          <button class="carousel-control-prev" type="button" data-mdb-target="#productCarousel" data-mdb-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-mdb-target="#productCarousel" data-mdb-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
          <?php endif; ?>
        </div>
        
        <!-- Thumbnail Navigation -->
        <?php if(count($product_images) > 1): ?>
        <div class="d-flex gap-2 mt-3 flex-wrap">
          <?php foreach($product_images as $index => $img_path): ?>
          <img src="/gadgetshop/assets/images/<?php echo htmlspecialchars($img_path); ?>" 
               class="thumbnail-img <?php echo $index === 0 ? 'active' : ''; ?>" 
               data-slide-to="<?php echo $index; ?>"
               onclick="var carousel = new mdb.Carousel(document.getElementById('productCarousel')); carousel.to(<?php echo $index; ?>); 
                        document.querySelectorAll('.thumbnail-img').forEach(t => t.classList.remove('active')); 
                        this.classList.add('active');"
               style="width: 80px; height: 80px; object-fit: cover; cursor: pointer; border: 2px solid <?php echo $index === 0 ? '#1976d2' : '#ddd'; ?>; border-radius: 8px;">
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
    
    <!-- Product Details -->
    <div class="col-md-6">
      <div class="card shadow-sm border-0 d-flex flex-column" style="height: 450px; overflow-y: auto;">
        <!-- Header Section -->
        <div class="p-3 border-bottom bg-light">
          <div class="d-flex gap-2 mb-2 flex-wrap">
            <?php if($product['brand_name']): ?>
            <span class="badge bg-secondary"><?php echo htmlspecialchars($product['brand_name']); ?></span>
            <?php endif; ?>
            <?php if($product['category_name']): ?>
            <span class="badge bg-info"><?php echo htmlspecialchars($product['category_name']); ?></span>
            <?php endif; ?>
            <?php if($product['is_new_arrival']): ?>
            <span class="badge bg-success"><i class="fas fa-sparkles me-1"></i>New</span>
            <?php endif; ?>
            <?php if($product['is_featured']): ?>
            <span class="badge bg-warning text-dark"><i class="fas fa-star me-1"></i>Featured</span>
            <?php endif; ?>
          </div>
          
          <h4 class="mb-2 fw-bold"><?php echo htmlspecialchars($product['title']); ?></h4>
          
          <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center">
              <span class="text-warning me-1">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
              </span>
              <small class="text-muted">4.5</small>
            </div>
            <?php if($product['stock'] > 0): ?>
            <span class="badge bg-success-subtle text-success"><i class="fas fa-check-circle me-1"></i>In Stock</span>
            <?php else: ?>
            <span class="badge bg-danger-subtle text-danger"><i class="fas fa-times-circle me-1"></i>Out of Stock</span>
            <?php endif; ?>
          </div>
        </div>

        <!-- Price Section -->
        <div class="p-3 border-bottom">
          <?php 
          $original_price = $product['price'];
          $discount = intval($product['discount_percentage'] ?? 0);
          if($discount > 0) {
            $original_price = $product['price'] / (1 - $discount/100);
          }
          ?>
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <h3 class="text-primary mb-0 fw-bold">৳<?php echo number_format($product['price'],2); ?></h3>
            <?php if($discount > 0): ?>
            <small class="text-muted text-decoration-line-through">৳<?php echo number_format($original_price, 2); ?></small>
            <span class="badge bg-danger"><?php echo $discount; ?>% OFF</span>
            <?php endif; ?>
          </div>
        </div>

        <?php if($product['stock'] > 0): ?>
        <form method="post" action="/gadgetshop/cart/cart.php" class="flex-fill d-flex flex-column">
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
          
          <!-- Key Info Section -->
          <div class="p-3 border-bottom flex-fill" style="overflow-y: auto;">
            <?php if($product['warranty'] || $product['model_number'] || $product['color'] || $product['weight']): ?>
            <div class="row g-2">
              <?php if($product['model_number']): ?>
              <div class="col-6">
                <small class="text-muted d-block">Model</small>
                <span class="fw-semibold small"><?php echo htmlspecialchars($product['model_number']); ?></span>
              </div>
              <?php endif; ?>
              <?php if($product['color']): ?>
              <div class="col-6">
                <small class="text-muted d-block">Color</small>
                <span class="fw-semibold small"><?php echo htmlspecialchars($product['color']); ?></span>
              </div>
              <?php endif; ?>
              <?php if($product['warranty']): ?>
              <div class="col-6">
                <small class="text-muted d-block">Warranty</small>
                <span class="fw-semibold small"><?php echo htmlspecialchars($product['warranty']); ?></span>
              </div>
              <?php endif; ?>
              <?php if($product['weight']): ?>
              <div class="col-6">
                <small class="text-muted d-block">Weight</small>
                <span class="fw-semibold small"><?php echo htmlspecialchars($product['weight']); ?></span>
              </div>
              <?php endif; ?>
            </div>
            <?php endif; ?>
          </div>
          
          <!-- Action Section -->
          <div class="p-3 bg-light">
            <div class="d-flex align-items-center gap-2 mb-3">
              <label class="form-label mb-0 fw-semibold small">Quantity:</label>
              <div class="d-flex align-items-center border rounded" style="max-width:140px; height: 40px;">
                <button type="button" class="btn btn-outline-secondary border-0 d-flex align-items-center justify-content-center" onclick="decrementQty()" style="width: 40px; height: 40px; font-size: 20px; padding: 0;">-</button>
                <span id="qtyDisplay" class="d-flex align-items-center justify-content-center fw-bold" style="color: #000; font-size: 18px; min-width: 50px;">1</span>
                <input type="hidden" id="qty" name="qty" value="1">
                <button type="button" class="btn btn-outline-secondary border-0 d-flex align-items-center justify-content-center" onclick="incrementQty()" style="width: 40px; height: 40px; font-size: 20px; padding: 0;">+</button>
              </div>
              <small class="text-muted ms-auto">Only <?php echo intval($product['stock']); ?> left</small>
            </div>
          
          <script>
          function decrementQty() {
            var input = document.getElementById('qty');
            var display = document.getElementById('qtyDisplay');
            var currentValue = parseInt(input.value);
            if (isNaN(currentValue) || currentValue <= 1) {
              input.value = 1;
              display.textContent = 1;
            } else {
              input.value = currentValue - 1;
              display.textContent = currentValue - 1;
            }
          }
          
          function incrementQty() {
            var input = document.getElementById('qty');
            var display = document.getElementById('qtyDisplay');
            var currentValue = parseInt(input.value);
            var maxValue = <?php echo intval($product['stock']); ?>;
            if (isNaN(currentValue)) {
              input.value = 1;
              display.textContent = 1;
            } else if (currentValue < maxValue) {
              input.value = currentValue + 1;
              display.textContent = currentValue + 1;
            }
          }
          </script>
          
          <?php if(isset($_SESSION['user_id'])): ?>
          <!-- Logged in users can order -->
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success flex-fill"><i class="fas fa-shopping-cart me-2"></i>Add to Cart</button>
            <a href="/gadgetshop/checkout/checkout.php?buy=1&pid=<?php echo $product['id']; ?>" class="btn btn-primary flex-fill"><i class="fas fa-bolt me-2"></i>Buy Now</a>
          </div>
          <?php else: ?>
          <!-- Not logged in - Show login prompt -->
          <div class="alert alert-warning mb-2 py-2 small">
            <i class="fas fa-info-circle"></i> Please <strong>login</strong> to order
          </div>
          <div class="d-flex gap-2">
            <a href="/gadgetshop/auth/login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="btn btn-primary flex-fill">
              <i class="fas fa-sign-in-alt me-2"></i>Login
            </a>
            <a href="/gadgetshop/auth/register.php" class="btn btn-outline-secondary flex-fill">
              <i class="fas fa-user-plus me-2"></i>Register
            </a>
          </div>
          <?php endif; ?>
          </div>
        </form>
        <?php else: ?>
        <div class="p-3">
          <button class="btn btn-secondary w-100" disabled><i class="fas fa-times-circle me-2"></i>Out of Stock</button>
        </div>
        <?php endif; ?>
        
       
      </div>
    </div>
  </div>

  <!-- Product Description & Reviews Tabs -->
  <div class="mt-5">
    <ul class="nav nav-tabs" id="productTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="description-tab" data-mdb-toggle="tab" data-mdb-target="#description" type="button" role="tab">Description</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="specifications-tab" data-mdb-toggle="tab" data-mdb-target="#specifications" type="button" role="tab">Specifications</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="reviews-tab" data-mdb-toggle="tab" data-mdb-target="#reviews" type="button" role="tab">Reviews (128)</button>
      </li>
    </ul>
    <div class="tab-content p-4 bg-white shadow-sm" id="productTabsContent">
      <div class="tab-pane fade show active" id="description" role="tabpanel">
        <h5 class="mb-3">Product Description</h5>
        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        
        <?php if($product['features']): ?>
        <div class="mt-4">
          <h6 class="fw-bold"><i class="fas fa-check-circle text-success me-2"></i>Key Features:</h6>
          <ul class="list-unstyled ms-4">
            <?php 
            $features = explode("\n", $product['features']);
            foreach($features as $feature): 
              if(trim($feature)):
            ?>
            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i><?php echo htmlspecialchars(trim($feature)); ?></li>
            <?php 
              endif;
            endforeach; 
            ?>
          </ul>
        </div>
        <?php endif; ?>
      </div>
      <div class="tab-pane fade" id="specifications" role="tabpanel">
        <h5 class="mb-3">Technical Specifications</h5>
        <table class="table table-bordered table-striped">
          <tbody>
            <?php if($product['brand_name']): ?>
            <tr>
              <th style="width: 200px;">Brand</th>
              <td><?php echo htmlspecialchars($product['brand_name']); ?></td>
            </tr>
            <?php endif; ?>
            
            <?php if($product['model_number']): ?>
            <tr>
              <th>Model Number</th>
              <td><?php echo htmlspecialchars($product['model_number']); ?></td>
            </tr>
            <?php endif; ?>
            
            <?php if($product['color']): ?>
            <tr>
              <th>Color</th>
              <td><?php echo htmlspecialchars($product['color']); ?></td>
            </tr>
            <?php endif; ?>
            
            <?php if($product['material']): ?>
            <tr>
              <th>Material</th>
              <td><?php echo htmlspecialchars($product['material']); ?></td>
            </tr>
            <?php endif; ?>
            
            <?php if($product['weight']): ?>
            <tr>
              <th>Weight</th>
              <td><?php echo htmlspecialchars($product['weight']); ?></td>
            </tr>
            <?php endif; ?>
            
            <?php if($product['dimensions']): ?>
            <tr>
              <th>Dimensions</th>
              <td><?php echo htmlspecialchars($product['dimensions']); ?></td>
            </tr>
            <?php endif; ?>
            
            <?php if($product['warranty']): ?>
            <tr>
              <th>Warranty</th>
              <td><?php echo htmlspecialchars($product['warranty']); ?></td>
            </tr>
            <?php endif; ?>
            
            <?php if($product['manufacturer']): ?>
            <tr>
              <th>Manufacturer</th>
              <td><?php echo htmlspecialchars($product['manufacturer']); ?></td>
            </tr>
            <?php endif; ?>
            
            <?php if($product['country_of_origin']): ?>
            <tr>
              <th>Country of Origin</th>
              <td><?php echo htmlspecialchars($product['country_of_origin']); ?></td>
            </tr>
            <?php endif; ?>
            
            <?php if($product['release_date']): ?>
            <tr>
              <th>Release Date</th>
              <td><?php echo date('F Y', strtotime($product['release_date'])); ?></td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
        
        <?php if($product['specifications']): ?>
        <div class="mt-4">
          <h6 class="fw-bold">Additional Specifications:</h6>
          <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['specifications'])); ?></p>
        </div>
        <?php endif; ?>
      </div>
      <div class="tab-pane fade" id="reviews" role="tabpanel">
        <h5 class="mb-4">Customer Reviews</h5>
        
        <!-- Review Summary -->
        <div class="row mb-4">
          <div class="col-md-4 text-center">
            <h2 class="display-4 mb-0">4.5</h2>
            <div class="text-warning mb-2">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <p class="text-muted">Based on 128 reviews</p>
          </div>
          <div class="col-md-8">
            <div class="mb-2">
              <span class="me-2">5 <i class="fas fa-star text-warning"></i></span>
              <div class="progress" style="height: 20px; width: 70%; display: inline-block;">
                <div class="progress-bar bg-warning" style="width: 75%">75%</div>
              </div>
            </div>
            <div class="mb-2">
              <span class="me-2">4 <i class="fas fa-star text-warning"></i></span>
              <div class="progress" style="height: 20px; width: 70%; display: inline-block;">
                <div class="progress-bar bg-warning" style="width: 15%">15%</div>
              </div>
            </div>
            <div class="mb-2">
              <span class="me-2">3 <i class="fas fa-star text-warning"></i></span>
              <div class="progress" style="height: 20px; width: 70%; display: inline-block;">
                <div class="progress-bar bg-warning" style="width: 7%">7%</div>
              </div>
            </div>
            <div class="mb-2">
              <span class="me-2">2 <i class="fas fa-star text-warning"></i></span>
              <div class="progress" style="height: 20px; width: 70%; display: inline-block;">
                <div class="progress-bar bg-warning" style="width: 2%">2%</div>
              </div>
            </div>
            <div class="mb-2">
              <span class="me-2">1 <i class="fas fa-star text-warning"></i></span>
              <div class="progress" style="height: 20px; width: 70%; display: inline-block;">
                <div class="progress-bar bg-warning" style="width: 1%">1%</div>
              </div>
            </div>
          </div>
        </div>

        <hr>

        <!-- Individual Reviews -->
        <div class="review-item mb-4 p-3 bg-light rounded">
          <div class="d-flex justify-content-between mb-2">
            <div>
              <strong>Rajesh Kumar</strong>
              <div class="text-warning">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
            </div>
            <small class="text-muted">2 days ago</small>
          </div>
          <p class="mb-0">Excellent product! Highly recommended. Great value for money and fast delivery.</p>
        </div>

        <div class="review-item mb-4 p-3 bg-light rounded">
          <div class="d-flex justify-content-between mb-2">
            <div>
              <strong>Priya Sharma</strong>
              <div class="text-warning">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
              </div>
            </div>
            <small class="text-muted">1 week ago</small>
          </div>
          <p class="mb-0">Very good product. Quality is top-notch. Would buy again!</p>
        </div>

        <div class="review-item mb-4 p-3 bg-light rounded">
          <div class="d-flex justify-content-between mb-2">
            <div>
              <strong>Amit Patel</strong>
              <div class="text-warning">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
              </div>
            </div>
            <small class="text-muted">2 weeks ago</small>
          </div>
          <p class="mb-0">Good product overall. Packaging could be better but the product itself is great.</p>
        </div>

        <button class="btn btn-outline-primary">Load More Reviews</button>
      </div>
    </div>
  </div>

 
  <!-- Related Products Carousel -->
  <div class="mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3>Related Products</h3>
      <a href="/gadgetshop/products/list.php?category=<?php echo $product['category_id']; ?>" class="btn btn-outline-primary btn-sm">View All</a>
    </div>
    
    <div id="relatedProductsCarousel" class="carousel slide" data-mdb-ride="carousel">
      <div class="carousel-inner">
        <?php
        // Fetch related products from same category
        $related = $conn->query("SELECT id, title, price, image, stock 
                                 FROM products 
                                 WHERE status='active' AND category_id={$product['category_id']} AND id != {$product['id']} 
                                 LIMIT 8");
        $related_products = [];
        while ($rp = $related->fetch_assoc()) {
          $related_products[] = $rp;
        }
        
        // Group products into slides of 4
        $chunks = array_chunk($related_products, 4);
        $first = true;
        foreach ($chunks as $chunk):
        ?>
        <div class="carousel-item <?php echo $first ? 'active' : ''; ?>">
          <div class="row g-3">
            <?php foreach ($chunk as $rp): ?>
            <div class="col-lg-3 col-md-6">
              <div class="product-card card h-100 border-0 shadow-sm">
                <div class="product-image-wrapper">
                  <img src="/gadgetshop/assets/images/<?php echo htmlspecialchars($rp['image']); ?>" 
                       class="card-img-top" 
                       alt="<?php echo htmlspecialchars($rp['title']); ?>">
                  <?php if($rp['stock'] < 10 && $rp['stock'] > 0): ?>
                  <span class="badge bg-warning position-absolute top-0 end-0 m-2">Low Stock</span>
                  <?php elseif($rp['stock'] == 0): ?>
                  <span class="badge bg-danger position-absolute top-0 end-0 m-2">Out of Stock</span>
                  <?php endif; ?>
                </div>
                <div class="card-body d-flex flex-column">
                  <h6 class="card-title mb-2"><?php echo htmlspecialchars($rp['title']); ?></h6>
                  <div class="text-warning mb-2">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                  </div>
                  <p class="card-text mt-auto mb-3">
                    <strong class="text-primary fs-5">৳<?php echo number_format($rp['price'], 2); ?></strong>
                  </p>
                  <a href="detail.php?id=<?php echo $rp['id']; ?>" class="btn btn-primary btn-sm w-100">View Details</a>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php 
        $first = false;
        endforeach; 
        ?>
      </div>
      
      <?php if (count($chunks) > 1): ?>
      <button class="carousel-control-prev" type="button" data-mdb-target="#relatedProductsCarousel" data-mdb-slide="prev" style="width: 5%;">
        <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
      </button>
      <button class="carousel-control-next" type="button" data-mdb-target="#relatedProductsCarousel" data-mdb-slide="next" style="width: 5%;">
        <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
      </button>
      <?php endif; ?>
    </div>
  </div>

  <?php endif; ?>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
