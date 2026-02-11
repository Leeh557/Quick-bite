<?php 
include("db_connect.php"); 
session_start(); 

// Ensure user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle Add to Cart (AJAX/POST)
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])){
    $product_id = intval($_POST['product_id']);
    $quantity   = intval($_POST['quantity']);

    // Check if product already in cart
    $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");
    if(mysqli_num_rows($check) > 0){
        // Update quantity
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + $quantity WHERE user_id='$user_id' AND product_id='$product_id'");
    } else {
        // Insert new item
        mysqli_query($conn, "INSERT INTO cart(user_id,product_id,quantity) VALUES('$user_id','$product_id','$quantity')");
    }
    echo "Item added to cart!";
    exit();
}

// Fetch cart items with product details
$cart_query = mysqli_query($conn, "SELECT c.cart_id, c.quantity, p.product_id, p.name, p.price, p.image 
                                     FROM cart c 
                                     JOIN products p ON c.product_id=p.product_id 
                                     WHERE c.user_id='$user_id'");
$cart_items = mysqli_fetch_all($cart_query, MYSQLI_ASSOC);
$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart - Food Ordering System</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <header>
    <div class="header-content">
      <div class="logo">FOODIE</div>
      <?php $active_page = "cart"; include("nav.php"); ?>
    </div>
  </header>

  <main>
    <div class="cart-container">
      <h2 class="section-title">Your Cart</h2>
      
      <?php if (!empty($cart_items)): ?>
        <div class="cart-items">
          <?php foreach ($cart_items as $item): 
            $subtotal = $item['quantity'] * $item['price'];
            $total += $subtotal;
          ?>
            <div class="cart-item" data-cart-id="<?php echo $item['cart_id']; ?>">
              <div class="cart-item-image">
                <img src="images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
              </div>
              <div class="cart-item-details">
                <div class="cart-item-name"><?php echo $item['name']; ?></div>
                <div class="cart-item-price">Tsh <?php echo number_format($item['price'], 0, ',', ','); ?> each</div>
              </div>
              <div class="cart-item-quantity">
                <button class="qty-btn qty-minus" data-cart-id="<?php echo $item['cart_id']; ?>">−</button>
                <span class="qty-value"><?php echo $item['quantity']; ?></span>
                <button class="qty-btn qty-plus" data-cart-id="<?php echo $item['cart_id']; ?>">+</button>
              </div>
              <div class="cart-item-subtotal">
                Tsh <?php echo number_format($subtotal, 0, ',', ','); ?>
              </div>
              <button class="cart-item-remove" data-cart-id="<?php echo $item['cart_id']; ?>" title="Remove item">
                ✕
              </button>
            </div>
          <?php endforeach; ?>
        </div>
        
        <div class="cart-summary">
          <div class="cart-summary-row">
            <span>Subtotal</span>
            <span>Tsh <?php echo number_format($total, 0, ',', ','); ?></span>
          </div>
          <div class="cart-summary-row">
            <span>Delivery Fee</span>
            <span>Free</span>
          </div>
          <div class="cart-summary-row total">
            <span>Total</span>
            <span>Tsh <?php echo number_format($total, 0, ',', ','); ?></span>
          </div>
          <a href="checkout.php" class="btn btn-lg btn-block mt-3">Proceed to Checkout</a>
        </div>
      <?php else: ?>
        <div class="cart-empty">
          <h2>Your cart is empty</h2>
          <p>Looks like you haven't added any items yet. Browse our menu and order something delicious!</p>
          <a href="menu.php" class="btn btn-lg">Browse Menu</a>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer>
    <p>&copy; 2026 Food Ordering System Designed by Lee</p>
  </footer>

  <style>
  .qty-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--gray-200);
    color: var(--gray-700);
    font-size: 1.25rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
  }
  .qty-btn:hover {
    background: var(--primary-color);
    color: white;
  }
  .cart-item-remove {
    background: none;
    border: none;
    color: var(--gray-500);
    font-size: 1.25rem;
    cursor: pointer;
    padding: 0.5rem;
    transition: color 0.2s;
  }
  .cart-item-remove:hover {
    color: var(--danger-color);
  }
  </style>
</body>
</html>
