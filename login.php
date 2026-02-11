<?php 
include("db_connect.php"); 
session_start(); 

// If already logged in, redirect to menu
if(isset($_SESSION['user_id'])){
    header("Location: menu.php");
    exit();
}

$error = "";

// Handle login submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Check user by email or phone
    $sql = "SELECT * FROM users WHERE email='$username' OR phone='$username'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row['password'])){
            // Set session
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['role'] = $row['role'];

            // Redirect based on role
            if($row['role'] == 'admin'){
                header("Location: php/admin.php");
            } else {
                header("Location: menu.php");
            }
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "No user found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Food Ordering System</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <header>
    <div class="header-content">
      <div class="logo">FOODIE</div>
      <?php $active_page = "login"; include("nav.php"); ?>
    </div>
  </header>

  <main>
    <form id="login-form" action="login.php" method="POST" class="form-container">
      <h1>Welcome Back!</h1>
      <p class="subtitle">Sign in to order your favorite food</p>
      
      <?php if($error): ?>
        <p class="form-error" style="text-align: center; padding: 0.75rem; background: rgba(220,53,69,0.1); border-radius: 8px; margin-bottom: 1rem;">
          <?php echo $error; ?>
        </p>
      <?php endif; ?>

      <div class="form-group">
        <label for="username">Email or Phone</label>
        <input type="text" id="username" name="username" placeholder="Enter your email or phone" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
      </div>

      <div class="form-group checkbox">
        <input type="checkbox" id="remember" name="remember">
        <label for="remember">Remember me</label>
      </div>

      <button type="submit" class="btn btn-lg btn-block">Login</button>

      <div class="form-links">
        <p><a href="forgot.php">Forgot password?</a></p>
        <p>Don't have an account? <a href="php/register.php">Register here</a></p>
      </div>
    </form>
  </main>

  <footer>
    <p>&copy; 2026 Food Ordering System</p>
  </footer>
</body>
</html>
