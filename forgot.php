<?php 
include("db_connect.php"); 
session_start(); 

// If already logged in, redirect to menu
if(isset($_SESSION['user_id'])){
    header("Location: menu.php");
    exit();
}

$success = "";
$error = "";

// Handle password reset request
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Check if email exists
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) > 0){
        // In a real application, you would:
        // 1. Generate a unique token
        // 2. Store it in the database with expiration
        // 3. Send an email with reset link
        
        // For now, we'll show a success message
        $success = "If an account exists with this email, you will receive password reset instructions.";
    } else {
        // Don't reveal if email exists or not for security
        $success = "If an account exists with this email, you will receive password reset instructions.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password - Food Ordering System</title>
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
    <form id="forgot-form" action="forgot.php" method="POST" class="form-container">
      <h1>Forgot Password?</h1>
      <p class="subtitle">Enter your email address and we'll send you instructions to reset your password.</p>
      
      <?php if($success): ?>
        <div class="form-success">
          <?php echo $success; ?>
        </div>
      <?php endif; ?>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
      </div>

      <button type="submit" class="btn btn-lg btn-block">Send Reset Link</button>

      <div class="form-links">
        <p><a href="login.php">← Back to Login</a></p>
      </div>
    </form>
  </main>

  <footer>
    <p>&copy; 2026 Food Ordering System</p>
  </footer>
</body>
</html>
