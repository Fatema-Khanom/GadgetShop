<?php
require_once __DIR__ . '/../includes/db.php';
session_start();

// Load settings
$settings = [];
$res = $conn->query("SELECT setting_key, setting_value FROM settings");
while($r = $res->fetch_assoc()){
  $settings[$r['setting_key']] = $r['setting_value'];
}

$pageTitle = 'Checkout - GadgetShop';
$order_placed = false;

// Calculate totals
$subtotal = 0; 
foreach($_SESSION['cart'] ?? [] as $pid=>$qty){
  $r = $conn->query("SELECT price FROM products WHERE id=".intval($pid))->fetch_assoc();
  if($r) $subtotal += $r['price']*$qty;
}
$tax = $subtotal * (floatval($settings['tax_rate'] ?? 0) / 100);
$shipping = floatval($settings['shipping_flat_rate'] ?? 0);
$total = $subtotal + $tax + $shipping;

// Handle COD order placement
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order_cod'])){
  $user_id = $_SESSION['user_id'] ?? null;
  $stmt = $conn->prepare('INSERT INTO orders (user_id, total, status) VALUES (?,?,?)');
  $status = 'Pending';
  $stmt->bind_param('ids', $user_id, $total, $status);
  if($stmt->execute()){
    $_SESSION['cart'] = [];
    $order_placed = $stmt->insert_id;
  }
}

include __DIR__ . '/../includes/header.php';

if($order_placed){
  echo '<div class="container mt-4"><div class="alert alert-success">✓ Order placed successfully! Order ID: '.intval($order_placed).'<br><a href="/gadgetshop/profile/profile.php">View Orders</a></div></div>';
  include __DIR__ . '/../includes/footer.php';
  exit;
}

?>

<main class="container mt-4">
  <h3>Checkout</h3>
  <div class="row">
    <div class="col-md-7">
      <div class="card shadow-sm mb-3">
        <div class="card-body">
          <h5>Shipping Address</h5>
          <form id="checkoutForm">
            <div class="mb-3"><label>Name</label><input id="name" class="form-control" required></div>
            <div class="mb-3"><label>Email</label><input id="email" type="email" class="form-control" required></div>
            <div class="mb-3"><label>Phone</label><input id="phone" class="form-control" required></div>
            <div class="mb-3"><label>Address</label><textarea id="address" class="form-control" required></textarea></div>
            <div class="row">
              <div class="col-md-6 mb-3"><label>City</label><input id="city" class="form-control" required></div>
              <div class="col-md-6 mb-3"><label>Postal Code</label><input id="postal" class="form-control" required></div>
            </div>
            <div class="mb-3">
              <label>Shipping Method</label>
              <select id="ship" class="form-control">
                <option>Standard (3-5 days)</option>
                <option>Express (1-2 days)</option>
              </select>
            </div>
          </form>
        </div>
      </div>

      <div class="card shadow-sm">
        <div class="card-body">
          <h5>Payment Method</h5>
          
          <?php if($settings['payment_gateway'] === 'razorpay' && !empty($settings['razorpay_key_id'])): ?>
          <button id="razorpayBtn" class="btn btn-primary w-100 mb-2">Pay with Razorpay</button>
          <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
          <script>
          document.getElementById('razorpayBtn').addEventListener('click', function(){
            var options = {
              "key": "<?php echo htmlspecialchars($settings['razorpay_key_id']); ?>",
              "amount": <?php echo intval($total * 100); ?>,
              "currency": "<?php echo htmlspecialchars($settings['currency']); ?>",
              "name": "GadgetShop",
              "description": "Order Payment",
              "handler": function (response){
                alert('Payment successful! Payment ID: ' + response.razorpay_payment_id);
                // Submit order to backend (add AJAX call here)
                window.location.href = '/gadgetshop/profile/profile.php';
              }
            };
            var rzp = new Razorpay(options);
            rzp.open();
          });
          </script>
          <?php endif; ?>

          <?php if($settings['payment_gateway'] === 'stripe' && !empty($settings['stripe_publishable_key'])): ?>
          <button id="stripeBtn" class="btn btn-primary w-100 mb-2">Pay with Stripe</button>
          <script src="https://js.stripe.com/v3/"></script>
          <script>
          var stripe = Stripe('<?php echo htmlspecialchars($settings['stripe_publishable_key']); ?>');
          document.getElementById('stripeBtn').addEventListener('click', function(){
            // Demo: redirect to Stripe Checkout (requires server-side session creation)
            alert('Stripe integration requires server-side session. Add backend endpoint to create checkout session.');
          });
          </script>
          <?php endif; ?>

          <?php if($settings['cod_enabled'] === '1'): ?>
          <form method="post" class="mt-2">
            <button name="place_order_cod" class="btn btn-success w-100">Cash on Delivery</button>
          </form>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="col-md-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5>Order Summary</h5>
          <ul class="list-group mb-3">
          <?php foreach($_SESSION['cart'] ?? [] as $pid=>$qty): 
            $r=$conn->query("SELECT title,price FROM products WHERE id=".intval($pid))->fetch_assoc(); 
            if(!$r) continue; 
            $line=$r['price']*$qty; 
          ?>
            <li class="list-group-item d-flex justify-content-between">
              <span><?php echo htmlspecialchars($r['title']); ?> x<?php echo $qty; ?></span>
              <strong>৳<?php echo number_format($line,2); ?></strong>
            </li>
          <?php endforeach; ?>
          </ul>
          
          <div class="d-flex justify-content-between mb-2">
            <span>Subtotal:</span>
            <span>৳<?php echo number_format($subtotal,2); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span>Tax (<?php echo $settings['tax_rate']; ?>%):</span>
            <span>৳<?php echo number_format($tax,2); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-3">
            <span>Shipping:</span>
            <span>৳<?php echo number_format($shipping,2); ?></span>
          </div>
          <hr>
          <div class="d-flex justify-content-between">
            <strong>Total:</strong>
            <strong class="text-primary">৳<?php echo number_format($total,2); ?></strong>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
