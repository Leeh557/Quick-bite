<?php 
include("db_connect.php"); 
session_start(); 

// Ensure user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get cart items for summary
$cart_query = mysqli_query($conn, "SELECT c.quantity, p.name, p.price 
                                     FROM cart c 
                                     JOIN products p ON c.product_id=p.product_id 
                                     WHERE c.user_id='$user_id'");
$cart_items = mysqli_fetch_all($cart_query, MYSQLI_ASSOC);
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['quantity'] * $item['price'];
}

$success = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $address = mysqli_real_escape_string($conn, $_POST['delivery_address']);
    $method  = $_POST['payment_method'];

    // Create new order with delivery address
    mysqli_query($conn, "INSERT INTO orders(user_id, delivery_address, status) VALUES('$user_id','$address','pending')");
    $order_id = mysqli_insert_id($conn);

    // Move cart items into order_items
    $cart_items_db = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id'");
    $total = 0;
    while($item = mysqli_fetch_assoc($cart_items_db)){
        $product_id = $item['product_id'];
        $quantity   = $item['quantity'];

        // Get product price
        $product = mysqli_query($conn, "SELECT price FROM products WHERE product_id='$product_id'");
        $prodRow = mysqli_fetch_assoc($product);
        $price   = $prodRow['price'];

        $subtotal = $price * $quantity;
        $total += $subtotal;

        // Store price in order_items so historical orders stay accurate
        mysqli_query($conn, "INSERT INTO order_items(order_id, product_id, quantity, price) 
                             VALUES('$order_id','$product_id','$quantity','$price')");
    }

    // Update order with total amount
    mysqli_query($conn, "UPDATE orders SET total_amount='$total' WHERE order_id='$order_id'");

    // Insert payment record
    mysqli_query($conn, "INSERT INTO payments(order_id, method, amount) 
                         VALUES('$order_id','$method','$total')");

    // Clear cart
    mysqli_query($conn, "DELETE FROM cart WHERE user_id='$user_id'");

    $success = "Order placed successfully! Your total is Tsh " . number_format($total, 0, ',', ',');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout - Food Ordering System</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <header>
    <div class="header-content">
      <div class="logo">FOODIE</div>
      <?php $active_page = ""; include("nav.php"); ?>
    </div>
  </header>

  <main>
    <div class="checkout-container">
      <h2 class="section-title">Checkout</h2>
      
      <?php if($success): ?>
        <div class="form-success">
          <h3>Order Confirmed!</h3>
          <p><?php echo $success; ?></p>
        </div>
        <div style="text-align: center; margin-top: 2rem;">
          <a href="my_orders.php" class="btn btn-lg">View My Orders</a>
          <a href="menu.php" class="btn btn-lg btn-outline" style="margin-left: 1rem;">Continue Shopping</a>
        </div>
      <?php else: ?>
        <!-- Order Summary -->
        <div class="checkout-summary">
          <h3>Order Summary</h3>
          <?php if (!empty($cart_items)): ?>
            <?php $sum_total = 0; ?>
            <?php foreach ($cart_items as $item): 
              $subtotal = $item['quantity'] * $item['price'];
              $sum_total += $subtotal;
            ?>
              <div class="checkout-item">
                <span><?php echo $item['name']; ?> × <?php echo $item['quantity']; ?></span>
                <span>Tsh <?php echo number_format($subtotal, 0, ',', ','); ?></span>
              </div>
            <?php endforeach; ?>
            <div class="cart-summary-row total" style="margin-top: 1rem; padding-top: 1rem;">
              <strong>Total to Pay</strong>
              <strong>Tsh <?php echo number_format($sum_total, 0, ',', ','); ?></strong>
            </div>
          <?php else: ?>
            <p>Your cart is empty. <a href="menu.php">Browse menu</a></p>
          <?php endif; ?>
        </div>

        <!-- Checkout Form -->
        <form method="POST" class="form-container">
          <h3 style="text-align: center; margin-bottom: 1.5rem;">Delivery Details</h3>
          
          <div class="form-group">
            <label for="delivery_address">Delivery Address *</label>
            <textarea id="delivery_address" name="delivery_address" placeholder="Enter your full delivery address..." required></textarea>
          </div>

          <div class="form-group">
            <label>Payment Method *</label>
            <div class="payment-methods">
              <label class="payment-option selected">
                <input type="radio" name="payment_method" value="cash" checked>
                <span class="label">Cash on Delivery</span>
              </label>
              <label class="payment-option">
                <input type="radio" name="payment_method" value="credit_card">
                <span class="label">Credit Card</span>
              </label>
              <label class="payment-option">
                <input type="radio" name="payment_method" value="mobile_money">
                <span class="label">Mobile Money</span>
              </label>
            </div>
          </div>

          <button type="submit" class="btn btn-lg btn-block">Place Order</button>
        </form>
      <?php endif; ?>
    </div>
  </main>

  <footer>
    <p>&copy; 2026 Food Ordering System Designed by Lee</p>
  </footer>

  <script>
  // Payment method selection
  document.querySelectorAll('.payment-option').forEach(option => {
    option.addEventListener('click', () => {
      document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
      option.classList.add('selected');
      option.querySelector('input').checked = true;
    });
  });
  </script>
</body>
</html>
