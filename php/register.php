<?php 
include("../db_connect.php"); 
session_start(); 

// If already logged in, redirect to menu
if(isset($_SESSION['user_id'])){
    header("Location: ../menu.php");
    exit();
}

$error = "";

// Handle registration submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $error = "Email already registered!";
    } else {
        $sql = "INSERT INTO users(full_name,email,phone,password,role) 
                VALUES('$name','$email','$phone','$password','customer')";
        if(mysqli_query($conn,$sql)){
            header("Location: ../login.php");
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Food Ordering System</title>
  <link rel="stylesheet" href="../css/style.css">
  <script src="../js/script.js" defer></script>
</head>
<body>
  <header>
    <div class="header-content">
      <div class="logo">FOODIE</div>
      <?php $base_path = "../"; $active_page = "register"; include("../nav.php"); ?>
    </div>
  </header>

  <main>
    <form id="register-form" action="register.php" method="POST" class="form-container">
      <h1>Create Account</h1>
      <p class="subtitle">Join us and order delicious food</p>
      
      <?php if($error): ?>
        <p class="form-error" style="text-align: center; padding: 0.75rem; background: rgba(220,53,69,0.1); border-radius: 8px; margin-bottom: 1rem;">
          <?php echo $error; ?>
        </p>
      <?php endif; ?>

      <div class="form-group">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required>
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
      </div>

      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="text" id="phone" name="phone" placeholder="Enter your phone number" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Create a password (min 6 characters)" required>
      </div>

      <button type="submit" class="btn btn-lg btn-block">Create Account</button>

      <div class="form-links">
        <p>Already have an account? <a href="../login.php">Login here</a></p>
      </div>
    </form>
  </main>

  <footer>
    <p>&copy; 2026 Food Ordering System</p>
  </footer>
</body>
</html>
