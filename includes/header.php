<?php
if (!isset($pageTitle)) $pageTitle = 'GadgetShop';

// Include database connection if not already included
if (!isset($conn)) {
  require_once __DIR__ . '/db.php';
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet">
    <link href="/gadgetshop/assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  </head>
  <body>
  <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
      <a class="navbar-brand fw-bold" href="/gadgetshop/"><i class="fas fa-mobile-alt me-2"></i>GadgetShop</a>
      <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarNav">
        <i class="fas fa-bars text-white"></i>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <!-- Search Form -->
        <form class="d-flex mx-auto my-2 my-lg-0" action="/gadgetshop/products/search.php" method="GET" style="max-width: 500px; width: 100%;">
          <div class="input-group">
            <input type="text" class="form-control" name="q" placeholder="Search products..." aria-label="Search" required>
            <button class="btn btn-light" type="submit">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </form>
        
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item"><a class="nav-link" href="/gadgetshop/">Home</a></li>
          
          <!-- Categories Dropdown -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-mdb-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-th-large me-1"></i>Categories
            </a>
            <ul class="dropdown-menu" aria-labelledby="categoriesDropdown">
              <?php
              // Fetch categories for dropdown
              $cat_query = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
              while ($cat = $cat_query->fetch_assoc()):
              ?>
              <li><a class="dropdown-item" href="/gadgetshop/products/list.php?category=<?php echo $cat['id']; ?>">
                <?php echo htmlspecialchars($cat['name']); ?>
              </a></li>
              <?php endwhile; ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item fw-bold" href="/gadgetshop/products/list.php">View All Products</a></li>
            </ul>
          </li>
          
          <li class="nav-item"><a class="nav-link" href="/gadgetshop/products/list.php">Products</a></li>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="/gadgetshop/cart/cart.php">
              <i class="fas fa-shopping-cart"></i>
              <span>Cart</span>
            </a>
          </li>
          <?php if(isset($_SESSION['user_id'])): ?>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="/gadgetshop/profile/profile.php">
              <i class="fas fa-user"></i>
              <span>Profile</span>
            </a>
          </li>
          <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/gadgetshop/auth/login.php">Login</a></li>
          <?php endif; ?>
          <li class="nav-item ms-2">
            <button id="darkModeToggle" class="btn btn-sm btn-light" title="Toggle Dark Mode">
              <i class="fas fa-moon"></i>
            </button>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div id="page-content">
