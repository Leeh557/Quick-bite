<?php
include("db_connect.php");
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all orders for this user
$orders = mysqli_query($conn, "SELECT o.order_id, o.total_amount, o.delivery_address, o.order_date, o.status,
                                      p.method AS payment_method
                               FROM orders o
                               LEFT JOIN payments p ON o.order_id = p.order_id
                               WHERE o.user_id = '$user_id'
                               ORDER BY o.order_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Orders - Food Ordering System</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <header>
    <div class="header-content">
      <div class="logo">FOODIE</div>
      <?php $active_page = "orders"; include("nav.php"); ?>
    </div>
  </header>

  <main>
    <div class="orders-container">
      <h2 class="section-title">My Orders</h2>
      
      <?php if (mysqli_num_rows($orders) > 0): ?>
        <?php while ($order = mysqli_fetch_assoc($orders)): ?>
          <div class="order-card">
            <div class="order-card-header">
              <div>
                <h3>Order #<?php echo $order['order_id']; ?></h3>
                <span class="order-date"><?php echo date('F d, Y - h:i A', strtotime($order['order_date'])); ?></span>
              </div>
              <span class="status-badge status-<?php echo $order['status']; ?>">
                <?php echo ucfirst($order['status']); ?>
              </span>
            </div>

            <div class="order-card-body">
              <?php
              $items = mysqli_query($conn, "SELECT oi.quantity, oi.price, pr.name, pr.image
                                            FROM order_items oi
                                            JOIN products pr ON oi.product_id = pr.product_id
                                            WHERE oi.order_id = '".$order['order_id']."'");
              while ($item = mysqli_fetch_assoc($items)):
                $sub = $item['quantity'] * $item['price'];
              ?>
                <div class="order-item">
                  <div class="order-item-details">
                    <span class="order-item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                    <span class="order-item-qty">× <?php echo $item['quantity']; ?></span>
                  </div>
                  <span class="order-item-price">Tsh <?php echo number_format($sub, 0, ',', ','); ?></span>
                </div>
              <?php endwhile; ?>
            </div>

            <div class="order-card-footer">
              <div class="order-details">
                <?php if ($order['payment_method']): ?>
                  <div>Payment: <strong><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></strong></div>
                <?php endif; ?>
                <?php if ($order['delivery_address']): ?>
                  <div>Delivery: <strong><?php echo htmlspecialchars($order['delivery_address']); ?></strong></div>
                <?php endif; ?>
              </div>
              <div class="order-total">
                Total: Tsh <?php echo number_format($order['total_amount'], 0, ',', ','); ?>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="empty-state">
          <h2>No orders yet</h2>
          <p>You haven't placed any orders. Browse our menu and order something delicious!</p>
          <a href="menu.php" class="btn btn-lg">Browse Menu</a>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer>
    <p>&copy; 2026 Food Ordering System Designed by Lee</p>
  </footer>
</body>
</html>
