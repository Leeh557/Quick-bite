<?php 
include("../db_connect.php"); 
session_start(); 

// Restrict access to admin only
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){ 
    die("Access denied"); 
}

// Handle Add Product
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = floatval($_POST['price']);
    $image = "";
    
    // Handle file upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES['image']['type'];
        
        if(in_array($file_type, $allowed_types)){
            $file_name = time() . '_' . basename($_FILES['image']['name']);
            $upload_path = '../images/' . $file_name;
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)){
                $image = $file_name;
            } else {
                $add_error = "Failed to upload image!";
            }
        } else {
            $add_error = "Invalid image type! Only JPEG, PNG, GIF, and WEBP are allowed.";
        }
    }

    // Validate price is positive
    if(!isset($add_error) && $price > 0){
        $image = mysqli_real_escape_string($conn, $image);
        $sql = "INSERT INTO products(name,category,price,image) VALUES('$name','$category','$price','$image')";
        mysqli_query($conn,$sql);
        $add_success = "Product added successfully!";
    } else if(!isset($add_error)) {
        $add_error = "Price must be greater than 0!";
    }
}

// Handle Delete Product
if(isset($_GET['delete_product'])){
    $id = intval($_GET['delete_product']);
    
    // First, check if product is in any cart
    $cart_check = mysqli_query($conn, "SELECT COUNT(*) as count FROM cart WHERE product_id='$id'");
    $cart_count = mysqli_fetch_assoc($cart_check)['count'];
    
    // Check if product is in any order
    $order_check = mysqli_query($conn, "SELECT COUNT(*) as count FROM order_items WHERE product_id='$id'");
    $order_count = mysqli_fetch_assoc($order_check)['count'];
    
    if($cart_count > 0 || $order_count > 0){
        // Remove from carts first, then delete product
        mysqli_query($conn, "DELETE FROM cart WHERE product_id='$id'");
        
        // For order_items, we can't delete as it would break order history
        // Instead, we'll just prevent deletion if product has been ordered
        if($order_count > 0){
            $delete_error = "Cannot delete product - it has been ordered. Consider marking it as unavailable instead.";
        } else {
            // Get image filename to delete the file too
            $img_query = mysqli_query($conn, "SELECT image FROM products WHERE product_id='$id'");
            if($img_row = mysqli_fetch_assoc($img_query)){
                $image_file = '../images/' . $img_row['image'];
                if(file_exists($image_file) && $img_row['image']){
                    unlink($image_file);
                }
            }
            mysqli_query($conn, "DELETE FROM products WHERE product_id='$id'");
            header("Location: admin.php?deleted=1");
            exit();
        }
    } else {
        // Get image filename to delete the file too
        $img_query = mysqli_query($conn, "SELECT image FROM products WHERE product_id='$id'");
        if($img_row = mysqli_fetch_assoc($img_query)){
            $image_file = '../images/' . $img_row['image'];
            if(file_exists($image_file) && $img_row['image']){
                unlink($image_file);
            }
        }
        mysqli_query($conn, "DELETE FROM products WHERE product_id='$id'");
        header("Location: admin.php?deleted=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Food Ordering System</title>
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
    <!-- Admin Messages -->
    <div style="max-width: 800px; margin: 0 auto;">
      <?php if(isset($_GET['deleted'])): ?>
        <div class="form-success">Product deleted successfully!</div>
      <?php endif; ?>
      <?php if(isset($delete_error)): ?>
        <div class="form-error" style="background: rgba(220,53,69,0.1); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;"><?php echo $delete_error; ?></div>
      <?php endif; ?>
      <?php if(isset($add_success)): ?>
        <div class="form-success"><?php echo $add_success; ?></div>
      <?php endif; ?>
      <?php if(isset($add_error)): ?>
        <div class="form-error" style="background: rgba(220,53,69,0.1); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;"><?php echo $add_error; ?></div>
      <?php endif; ?>
    </div>

    <!-- Manage Products -->
    <section>
      <h2 class="section-title">Manage Products</h2>
      
      <div class="form-container" style="max-width: 600px;">
        <h3 style="margin-bottom: 1rem;">Add New Product</h3>
        <form method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <label for="name">Product Name</label>
            <input type="text" id="name" name="name" placeholder="Enter product name" required>
          </div>
          <div class="form-group">
            <label for="category">Category</label>
            <input type="text" id="category" name="category" placeholder="e.g., Main Course, Drinks, Dessert" required>
          </div>
          <div class="form-group">
            <label for="price">Price (Tsh)</label>
            <input type="number" step="0.01" id="price" name="price" placeholder="0.00" required>
          </div>
          <div class="form-group">
            <label for="image">Product Image</label>
            <input type="file" id="image" name="image" accept="image/*" required>
          </div>
          <button type="submit" name="add_product" class="btn btn-lg btn-block">Add Product</button>
        </form>
      </div>

      <h3 style="margin: 2rem 0 1rem;">Product List</h3>
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Image</th>
              <th>Name</th>
              <th>Category</th>
              <th>Price</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = mysqli_query($conn,"SELECT * FROM products");
            while($row=mysqli_fetch_assoc($result)){
              $img_src = $row['image'] ? '../images/'.$row['image'] : '../images/placeholder.png';
              echo "<tr>
                      <td>".$row['product_id']."</td>
                      <td><img src='".$img_src."' alt='".$row['name']."' style='width:60px;height:60px;object-fit:cover;border-radius:8px;'></td>
                      <td>".$row['name']."</td>
                      <td>".$row['category']."</td>
                      <td>Tsh ".number_format($row['price'],0,',',',')."</td>
                      <td><a href='admin.php?delete_product=".$row['product_id']."' class='btn btn-sm' onclick='return confirm(\"Are you sure you want to delete this product?\")'>Delete</a></td>
                    </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Manage Orders -->
    <section>
      <h2 class="section-title">Manage Orders</h2>
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Order ID</th>
              <th>User</th>
              <th>Date</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $orders = mysqli_query($conn,"SELECT o.order_id, u.full_name, o.order_date, o.status 
                                          FROM orders o JOIN users u ON o.user_id=u.user_id");
            while($row=mysqli_fetch_assoc($orders)){
              echo "<tr>
                      <td>".$row['order_id']."</td>
                      <td>".$row['full_name']."</td>
                      <td>".$row['order_date']."</td>
                      <td><span class='status-badge status-".$row['status']."'>".ucfirst($row['status'])."</span></td>
                      <td><a href='update_order.php?id=".$row['order_id']."' class='btn btn-sm'>Update</a></td>
                    </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Manage Users -->
    <section>
      <h2 class="section-title">Manage Users</h2>
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>User ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Role</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $users = mysqli_query($conn,"SELECT * FROM users");
            while($row=mysqli_fetch_assoc($users)){
              echo "<tr>
                      <td>".$row['user_id']."</td>
                      <td>".$row['full_name']."</td>
                      <td>".$row['email']."</td>
                      <td>".$row['phone']."</td>
                      <td>".ucfirst($row['role'])."</td>
                    </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <footer>
    <p>&copy; 2026 Food Ordering System Designed by Lee</p>
  </footer>
</body>
</html>
