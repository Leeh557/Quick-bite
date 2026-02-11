<?php
// Shared navigation - include this in all pages
// Set $base_path before including: "" for root files, "../" for php/ subdirectory files
// Set $active_page to highlight the current page: "home", "menu", "cart", "orders", "register", "login", "admin"
if (!isset($base_path)) $base_path = "";
if (!isset($active_page)) $active_page = "";

$is_logged_in = isset($_SESSION['user_id']);
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
$user_name = "";

$cart_count = 0;
if ($is_logged_in && isset($conn)) {
    $uid = $_SESSION['user_id'];
    $name_query = mysqli_query($conn, "SELECT full_name FROM users WHERE user_id='$uid'");
    if ($name_query && mysqli_num_rows($name_query) > 0) {
        $user_name = mysqli_fetch_assoc($name_query)['full_name'];
    }
    // Get cart count
    $cart_query = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id='$uid'");
    if ($cart_query && mysqli_num_rows($cart_query) > 0) {
        $cart_row = mysqli_fetch_assoc($cart_query);
        $cart_count = $cart_row['total'] ? intval($cart_row['total']) : 0;
    }
}
?>
<button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
  <span class="hamburger">☰</span>
</button>
<nav id="mainNav">
  <a href="<?php echo $base_path; ?>index.php" <?php if($active_page=='home') echo 'class="active"'; ?>>
    Home
  </a>
  <a href="<?php echo $base_path; ?>menu.php" <?php if($active_page=='menu') echo 'class="active"'; ?>>
    Menu
  </a>

  <?php if ($is_logged_in): ?>
    <a href="<?php echo $base_path; ?>cart.php" <?php if($active_page=='cart') echo 'class="active"'; ?>>
      Cart
      <?php if ($cart_count > 0): ?>
        <span class="cart-badge" id="cart-count"><?php echo $cart_count; ?></span>
      <?php endif; ?>
    </a>
    <a href="<?php echo $base_path; ?>my_orders.php" <?php if($active_page=='orders') echo 'class="active"'; ?>>
      My Orders
    </a>
    <?php if ($is_admin): ?>
      <a href="<?php echo $base_path; ?>php/admin.php" <?php if($active_page=='admin') echo 'class="active"'; ?>>
        Admin
      </a>
    <?php endif; ?>
    <span class="nav-user">Hi, <?php echo htmlspecialchars($user_name); ?></span>
    <a href="<?php echo $base_path; ?>logout.php" class="nav-logout">
      Logout
    </a>
  <?php else: ?>
    <a href="<?php echo $base_path; ?>php/register.php" <?php if($active_page=='register') echo 'class="active"'; ?>>
      Register
    </a>
    <a href="<?php echo $base_path; ?>login.php" <?php if($active_page=='login') echo 'class="active"'; ?>>
      Login
    </a>
  <?php endif; ?>
</nav>
