<?php
require_once __DIR__ . '/../includes/db.php';
session_start();

// Handle add to cart
if($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add'){
  $pid = intval($_POST['product_id']); $qty = max(1,intval($_POST['qty']));
  if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
  if(isset($_SESSION['cart'][$pid])) $_SESSION['cart'][$pid] += $qty; else $_SESSION['cart'][$pid] = $qty;
  header('Location: /gadgetshop/cart/cart.php'); exit;
}

// Handle remove from cart
if(isset($_GET['remove'])){
  $pid = intval($_GET['remove']);
  unset($_SESSION['cart'][$pid]);
  header('Location: /gadgetshop/cart/cart.php'); exit;
}

// Handle update quantity
if($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update'){
  foreach($_POST['qty'] ?? [] as $pid => $qty){
    $qty = max(1, intval($qty));
    if(isset($_SESSION['cart'][$pid])){
      $_SESSION['cart'][$pid] = $qty;
    }
  }
  header('Location: /gadgetshop/cart/cart.php'); exit;
}

$pageTitle = 'Shopping Cart - GadgetShop';
include __DIR__ . '/../includes/header.php';
?>

<main class="container mt-4">
  <h3 class="mb-4"><i class="fas fa-shopping-cart me-2"></i>Shopping Cart</h3>
  
  <?php if(empty($_SESSION['cart'])): ?>
    <div class="card shadow-sm text-center p-5">
      <i class="fas fa-shopping-cart text-muted" style="font-size:4rem;"></i>
      <h4 class="mt-3">Your cart is empty</h4>
      <p class="text-muted">Start adding some awesome gadgets!</p>
      <a href="/gadgetshop/products/list.php" class="btn btn-primary mt-2">Browse Products</a>
    </div>
  <?php else: ?>
    <div class="row">
      <div class="col-md-8">
        <div class="card shadow-sm">
          <div class="card-body">
            <form method="post">
              <input type="hidden" name="action" value="update">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                <?php $total=0; foreach($_SESSION['cart'] as $pid=>$qty):
                  $r = $conn->query("SELECT id,title,price,image FROM products WHERE id=".intval($pid))->fetch_assoc();
                  if(!$r) continue;
                  $line = $r['price']*$qty; $total += $line;
                ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="/gadgetshop/assets/images/<?php echo htmlspecialchars($r['image']); ?>" style="width:60px;height:60px;object-fit:cover;border-radius:8px;" class="me-3">
                      <strong><?php echo htmlspecialchars($r['title']); ?></strong>
                    </div>
                  </td>
                  <td class="align-middle">৳<?php echo number_format($r['price'],2); ?></td>
                  <td class="align-middle">
                    <input type="number" name="qty[<?php echo $pid; ?>]" value="<?php echo $qty; ?>" min="1" class="form-control" style="width:80px;">
                  </td>
                  <td class="align-middle"><strong>৳<?php echo number_format($line,2); ?></strong></td>
                  <td class="align-middle">
                    <a href="cart.php?remove=<?php echo $pid; ?>" class="btn btn-sm btn-outline-danger" title="Remove">
                      <i class="fas fa-trash"></i>
                    </a>
                  </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
              </table>
              <button class="btn btn-secondary">Update Cart</button>
            </form>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="mb-3">Cart Summary</h5>
            <div class="d-flex justify-content-between mb-2">
              <span>Subtotal:</span>
              <strong>৳<?php echo number_format($total,2); ?></strong>
            </div>
            <div class="d-flex justify-content-between mb-2 text-muted">
              <span>Shipping:</span>
              <span>Calculated at checkout</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-3">
              <strong>Total:</strong>
              <strong class="text-primary fs-5">৳<?php echo number_format($total,2); ?></strong>
            </div>
            <a href="/gadgetshop/checkout/checkout.php" class="btn btn-success w-100 btn-lg">
              <i class="fas fa-lock me-2"></i>Proceed to Checkout
            </a>
            <a href="/gadgetshop/products/list.php" class="btn btn-outline-secondary w-100 mt-2">
              Continue Shopping
            </a>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
