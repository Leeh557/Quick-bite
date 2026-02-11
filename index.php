<?php
include("db_connect.php");
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Food Ordering System - Fresh Meals, Fast Delivery</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <header>
    <div class="header-content">
      <div class="logo">FOODIE</div>
      <?php $active_page = "home"; include("nav.php"); ?>
    </div>
  </header>

  <section class="announcements">
    <div class="announcements-content">
      <span>Free delivery above Tsh 50,000</span>
      <span>Try our new Pizza flavors</span>
      <span>30% off on first order</span>
      <span>Free delivery above Tsh 50,000</span>
      <span>Try our new Pizza flavors</span>
      <span>30% off on first order</span>
    </div>
  </section>

  <section class="hero">
    <div class="hero-content">
      <h1>Karibu! Order chakula chako kwa urahisi</h1>
      <p>Fresh meals, fast delivery, easy ordering.</p>
      <a href="menu.php" class="btn btn-lg">View Menu</a>
    </div>
  </section>

  <section class="featured">
    <h2>Popular Dishes</h2>
    <div class="food-grid">
      <div class="food-card">
        <div class="food-card-image">
          <img src="images/pizza.jpeg" alt="Pizza">
          <span class="price-badge">Tsh 30,000</span>
        </div>
        <div class="food-card-content">
          <h3>Cheese Pizza</h3>
          <button class="btn btn-block add-to-cart" data-id="1" data-name="Cheese Pizza" data-price="30000">Add to Cart</button>
        </div>
      </div>
      <div class="food-card">
        <div class="food-card-image">
          <img src="images/beef bugger.jpeg" alt="Beef Burger">
          <span class="price-badge">Tsh 15,000</span>
        </div>
        <div class="food-card-content">
          <h3>Beef Burger</h3>
          <button class="btn btn-block add-to-cart" data-id="2" data-name="Beef Burger" data-price="15000">Add to Cart</button>
        </div>
      </div>
      <div class="food-card">
        <div class="food-card-image">
          <img src="images/pilau.jpg" alt="Pilau">
          <span class="price-badge">Tsh 10,000</span>
        </div>
        <div class="food-card-content">
          <h3>Pilau</h3>
          <button class="btn btn-block add-to-cart" data-id="3" data-name="Pilau" data-price="10000">Add to Cart</button>
        </div>
      </div>
    </div>
    <div style="text-align: center; margin-top: 2rem;">
      <a href="menu.php" class="btn btn-lg btn-outline">View Full Menu</a>
    </div>
  </section>

  <section class="contact">
    <h2>Contact Us</h2>
    <div class="contact-info">
      <p><strong>Address:</strong> Tabata, Dar es Salaam, Tanzania</p>
      <p><strong>Phone:</strong> +255 774182144</p>
      <p><strong>Email:</strong> info@foodordering.com</p>
    </div>
  </section>

  <div class="social-icons">
    <a href="https://twitter.com"><img src="images/twitter.png" alt="Twitter"></a>
    <a href="https://instagram.com"><img src="images/instagram.jpg" alt="Instagram"></a>
    <a href="https://wa.me/255774182144"><img src="images/whatsapp icon.jpg" alt="WhatsApp"></a>
    <a href="https://facebook.com"><img src="images/facebook.png" alt="Facebook"></a>
  </div>

  <footer>
    <p>&copy; 2026 Food Ordering System Designed by Lee</p>
  </footer>
</body>
</html>
