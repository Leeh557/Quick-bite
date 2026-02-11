<?php 
include("../db_connect.php"); 
session_start(); 

// Restrict access to admin only
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){ 
    die("Access denied"); 
}

$success = "";
$error = "";

// Get order ID from URL
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($order_id == 0){
    header("Location: admin.php");
    exit();
}

// Fetch order details
$order_query = mysqli_query($conn, "SELECT o.*, u.full_name, u.email, u.phone 
                                    FROM orders o 
                                    JOIN users u ON o.user_id = u.user_id 
                                    WHERE o.order_id = '$order_id'");

if(mysqli_num_rows($order_query) == 0){
    header("Location: admin.php");
    exit();
}

$order = mysqli_fetch_assoc($order_query);

// Handle status update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])){
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update_sql = "UPDATE orders SET status = '$new_status' WHERE order_id = '$order_id'";
    if(mysqli_query($conn, $update_sql)){
        $success = "Order status updated successfully!";
        // Refresh order data
        $order['status'] = $new_status;
    } else {
        $error = "Error updating order: " . mysqli_error($conn);
    }
}

// Fetch order items
$items_query = mysqli_query($conn, "SELECT oi.*, p.name, p.image 
                                    FROM order_items oi 
                                    JOIN products p ON oi.product_id = p.product_id 
                                    WHERE oi.order_id = '$order_id'");

// Fetch payment info
$payment_query = mysqli_query($conn, "SELECT * FROM payments WHERE order_id = '$order_id'");
$payment = mysqli_fetch_assoc($payment_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Order #<?php echo $order_id; ?> - Admin</title>
  <link rel="stylesheet" href="../css/style.css">
  <script src="../js/script.js" defer></script>
</head>
<body>
  <header>
    <div class="header-content">
      <div class="logo">FOODIE Admin</div>
      <?php $base_path = "../"; $active_page = "admin"; include("../nav.php"); ?>
    </div>
  </header>

  <main>
    <div style="max-width: 800px; margin: 0 auto;">
      <?php if($success): ?>
        <div class="form-success"><?php echo $success; ?></div>
      <?php endif; ?>
      
      <?php if($error): ?>
        <div class="form-error" style="background: rgba(220,53,69,0.1); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;"><?php echo $error; ?></div>
      <?php endif; ?>

      <!-- Order Info -->
      <div class="checkout-summary">
        <h3>Order #<?php echo $order_id; ?> Information</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem;">
          <div>
            <strong>Customer:</strong><br>
            <?php echo htmlspecialchars($order['full_name']); ?>
          </div>
          <div>
            <strong>Email:</strong><br>
            <?php echo htmlspecialchars($order['email']); ?>
          </div>
          <div>
            <strong>Phone:</strong><br>
            <?php echo htmlspecialchars($order['phone']); ?>
          </div>
          <div>
            <strong>Order Date:</strong><br>
            <?php echo date('M d, Y - h:i A', strtotime($order['order_date'])); ?>
          </div>
          <div>
            <strong>Delivery Address:</strong><br>
            <?php echo htmlspecialchars($order['delivery_address']); ?>
          </div>
          <div>
            <strong>Total Amount:</strong><br>
            <span style="color: var(--primary-color); font-weight: bold; font-size: 1.1rem;">
              Tsh <?php echo number_format($order['total_amount'], 0, ',', ','); ?>
            </span>
          </div>
          <div>
            <strong>Payment Method:</strong><br>
            <?php echo $payment ? ucfirst(str_replace('_', ' ', $payment['method'])) : 'N/A'; ?>
          </div>
          <div>
            <strong>Current Status:</strong><br>
            <span class="status-badge status-<?php echo $order['status']; ?>">
              <?php echo ucfirst($order['status']); ?>
            </span>
          </div>
        </div>
      </div>

      <!-- Order Items -->
      <div class="checkout-summary" style="margin-top: 1.5rem;">
        <h3>Order Items</h3>
        <?php while($item = mysqli_fetch_assoc($items_query)): ?>
          <div class="checkout-item">
            <span><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?></span>
            <span>Tsh <?php echo number_format($item['quantity'] * $item['price'], 0, ',', ','); ?></span>
          </div>
        <?php endwhile; ?>
      </div>

      <!-- Update Status Form -->
      <div class="form-container" style="max-width: 400px; margin-top: 1.5rem;">
        <h3 style="margin-bottom: 1rem;">Update Order Status</h3>
        <form method="POST">
          <div class="form-group">
            <label for="status">New Status:</label>
            <select id="status" name="status" required>
              <option value="pending" <?php if($order['status'] == 'pending') echo 'selected'; ?>>Pending</option>
              <option value="confirmed" <?php if($order['status'] == 'confirmed') echo 'selected'; ?>>Confirmed</option>
              <option value="preparing" <?php if($order['status'] == 'preparing') echo 'selected'; ?>>Preparing</option>
              <option value="out_for_delivery" <?php if($order['status'] == 'out_for_delivery') echo 'selected'; ?>>Out for Delivery</option>
              <option value="delivered" <?php if($order['status'] == 'delivered') echo 'selected'; ?>>Delivered</option>
              <option value="cancelled" <?php if($order['status'] == 'cancelled') echo 'selected'; ?>>Cancelled</option>
            </select>
          </div>
          
          <button type="submit" name="update_status" class="btn btn-lg btn-block">Update Status</button>
        </form>
        
        <a href="admin.php" class="btn btn-outline btn-block" style="margin-top: 1rem;">← Back to Dashboard</a>
      </div>
    </div>
  </main>

  <footer>
    <p>&copy; 2026 Food Ordering System Designed by Lee</p>
  </footer>
</body>
</html>
