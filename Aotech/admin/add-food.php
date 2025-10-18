<?php 
include('../config/constant.php'); 

// Check if form is submitted
if(isset($_POST['submit'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $active = mysqli_real_escape_string($conn, $_POST['active']);

  // Image handling: prefer uploaded file, otherwise use selected existing image
  $image_name = "";
  // Check if an existing image was selected
  $existing_image = isset($_POST['existing_image']) ? mysqli_real_escape_string($conn, $_POST['existing_image']) : '';

  if(isset($_FILES['image']['name']) && $_FILES['image']['name']!=""){
    $image_name = $_FILES['image']['name'];
    $image_name_parts = explode('.', $image_name);
    $ext = end($image_name_parts);
    $image_name = "Food_".rand(000,999).'.'.$ext;

    $source_path = $_FILES['image']['tmp_name'];
    $destination_path = "../images/food/".$image_name;
        
    // Check if directory exists
    if (!is_dir("../images/food/")) {
      mkdir("../images/food/", 0755, true);
    }
        
    $upload = move_uploaded_file($source_path, $destination_path);

    if($upload==false){
      $_SESSION['add'] = "<div class='error'>Failed to upload image.</div>";
      header('location:'.SITEURL.'admin/add-food.php');
      exit();
    }
  } elseif(!empty($existing_image) && file_exists('../images/food/'.$existing_image)) {
    // Use an existing image from the server
    $image_name = $existing_image;
  }

    // FIXED: Correct SQL syntax - use VALUES instead of SET
    $sql = "INSERT INTO tbl_managefood (title, description, price, image_name, category_id, stock, active) 
            VALUES ('$title', '$description', '$price', '$image_name', '$category', '$stock', '$active')";
    
    // Execute query
    $res = mysqli_query($conn, $sql);

    // Check if query executed successfully
    if($res == true){
        $_SESSION['add'] = "<div class='success'>Food Added Successfully!</div>";
    } else {
        $_SESSION['add'] = "<div class='error'>Failed to Add Food. Error: " . mysqli_error($conn) . "</div>";
    }

    header('location:'.SITEURL.'admin/manage-food.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Food - Food Inventory System</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <div class="sidebar">
    <div class="logo">
      <i class="fas fa-utensils"></i>
      <h2>Add Food</h2>
    </div>
    <div class="menu">
      <ul>
        <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="manage-admin.php"><i class="fas fa-users-cog"></i> Admin</a></li>
        <li><a href="manage-category.php"><i class="fas fa-tags"></i> Categories</a></li>
        <li><a href="manage-food.php"><i class="fas fa-hamburger"></i> Food Items</a></li>
        <li><a href="dashboard.php"><i class="fas fa-chart-bar"></i> Reports </a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout (<?php echo isset($_SESSION['user']) ? $_SESSION['user'] : 'Admin'; ?>)</a></li>
      </ul>
    </div>
  </div>

  <div class="main">
    <div class="main-content">
      <div class="wrapper">
        <h1>Add Food</h1>

        <?php 
          if(isset($_SESSION['add'])){ 
            echo $_SESSION['add']; 
            unset($_SESSION['add']); 
          }
        ?>

        <form action="" method="POST" enctype="multipart/form-data">
          <table class="tbl-30">
            <tr>
              <td>Title:</td>
              <td><input type="text" name="title" placeholder="Food title" required></td>
            </tr>

            <tr>
              <td>Price:</td>
              <td><input type="number" name="price" step="0.01" placeholder="₱" required></td>
            </tr>

            <tr>
              <td>Select Image:</td>
              <td>
                <input type="file" name="image">
                <div style="margin-top:8px;">Or choose existing image:</div>
                <select name="existing_image">
                  <option value="">-- Select existing image --</option>
                  <?php
                    $images_dir = __DIR__ . '/../images/food/';
                    if(is_dir($images_dir)){
                      $files = scandir($images_dir);
                      $allowed = ['jpg','jpeg','png','gif','webp'];
                      foreach($files as $f){
                        if(in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), $allowed)){
                          echo '<option value="'.htmlspecialchars($f).'">'.htmlspecialchars($f).'</option>';
                        }
                      }
                    }
                  ?>
                </select>
              </td>
            </tr>

            <tr>
              <td>Category:</td>
              <td>
                <select name="category" required>
                  <option value="">Select Category</option>
                  <?php
                    $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                    $res = mysqli_query($conn, $sql);
                    $count = mysqli_num_rows($res);
                    if($count>0){
                      while($row=mysqli_fetch_assoc($res)){
                        echo "<option value='".$row['id']."'>".$row['title']."</option>";
                      }
                    } else {
                      echo "<option value='0'>No Categories Found</option>";
                    }
                  ?>
                </select>
              </td>
            </tr>

            <tr>
              <td>Active:</td>
              <td>
                <input type="radio" name="active" value="Yes" checked> Yes
                <input type="radio" name="active" value="No"> No
              </td>
            </tr>

            <tr>
              <td colspan="2">
                <input type="submit" name="submit" value="Add Food" class="btn-secondary">
              </td>
            </tr>
          </table>
        </form>
      </div>
    </div>
  </div>
</body>
</html>