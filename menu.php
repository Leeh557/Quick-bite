<?php 
include("db_connect.php"); 
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Menu - Food Ordering System</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <header>
    <div class="header-content">
      <div class="logo">FOODIE</div>
      <?php $active_page = "menu"; include("nav.php"); ?>
    </div>
    <!-- Search Bar -->
    <div class="search-bar">
      <input type="text" id="searchBar" placeholder="Search delicious food...">
    </div>
  </header>

  <main>
    <h2 class="section-title">Our Menu</h2>
    
    <!-- Food Grid -->
    <div class="food-grid">
      <?php
      // Fetch products from DB
      $result = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");
      while($row = mysqli_fetch_assoc($result)){
        echo '<div class="food-card">
                <div class="food-card-image">
                  <img src="images/'.$row['image'].'" alt="'.$row['name'].'">
                  <span class="price-badge">Tsh '.number_format($row['price'],0,',',',').'</span>
                  <button class="quick-add add-to-cart" 
                          data-id="'.$row['product_id'].'" 
                          data-name="'.$row['name'].'" 
                          data-price="'.$row['price'].'"
                          title="Quick Add">
                    +
                  </button>
                </div>
                <div class="food-card-content">
                  <h3>'.$row['name'].'</h3>
                  <button class="btn btn-block add-to-cart" 
                          data-id="'.$row['product_id'].'" 
                          data-name="'.$row['name'].'" 
                          data-price="'.$row['price'].'">
                    Add to Cart
                  </button>
                </div>
              </div>';
      }
      ?>
    </div>
  </main>

  <footer>
    <div class="social-icons">
      <a href="https://twitter.com"><img src="images/twitter.png" alt="Twitter"></a>
      <a href="https://instagram.com"><img src="images/instagram.jpg" alt="Instagram"></a>
      <a href="https://wa.me/255774182144"><img src="images/whatsapp icon.jpg" alt="WhatsApp"></a>
      <a href="https://facebook.com"><img src="images/facebook.png" alt="Facebook"></a>
    </div>
    <p>&copy; 2026 Food Ordering System Designed by Lee</p>
  </footer>
</body>
</html>
