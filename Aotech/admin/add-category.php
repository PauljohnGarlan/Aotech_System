<?php 
include('../config/constant.php');

// Check if user is logged in
if(!isset($_SESSION['user']) || $_SESSION['user'] == 'Guest'){
    header('location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Category - Food Inventory System</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <div class="sidebar">
    <div class="logo">
      <i class="fas fa-utensils"></i>
      <h2>FoodTrack</h2>
    </div>
    <div class="menu">
      <ul>
        <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="manage-admin.php"><i class="fas fa-users-cog"></i> Admin</a></li>
        <li><a href="manage-category.php"><i class="fas fa-tags"></i> Categories</a></li>
        <li><a href="manage-food.php"><i class="fas fa-hamburger"></i> Food Items</a></li>
        <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout (<?php echo htmlspecialchars($_SESSION['user']); ?>)</a></li>
      </ul>
    </div>
  </div>

  <div class="main">
    <div class="main-content">
      <div class="wrapper">
        <h1>Add Category</h1>
        <br>

        <?php 
          if(isset($_SESSION['add'])) {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
          }
        ?>

        <form action="" method="POST" enctype="multipart/form-data">
          <table class="tbl-30">
            <tr>
              <td>Title:</td>
              <td><input type="text" name="title" placeholder="Category title" required></td>
            </tr>

            <tr>
              <td>Select Image:</td>
              <td><input type="file" name="image"></td>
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
                <input type="submit" name="submit" value="Add Category" class="btn-secondary">
                <a href="manage-category.php" class="btn-danger" style="padding: 12px 25px; text-decoration: none;">Cancel</a>
              </td>
            </tr>
          </table>
        </form>
      </div>
    </div>
  </div>
</body>
</html>

<?php
if(isset($_POST['submit'])){
  $title = mysqli_real_escape_string($conn, $_POST['title']);
  $active = mysqli_real_escape_string($conn, $_POST['active']);

  // Image upload
  if(isset($_FILES['image']['name']) && $_FILES['image']['name']!=""){
    $images_name = $_FILES['image']['name'];
    $ext = end(explode('.', $images_name));
    $images_name = "Category_".rand(000,999).'.'.$ext;

    $source_path = $_FILES['image']['tmp_name'];
    $destination_path = "../images/category/".$images_name;
    $upload = move_uploaded_file($source_path, $destination_path);

    if($upload==false){
      $_SESSION['add'] = "<div class='error'>Failed to upload image.</div>";
      header('location: add-category.php');
      die();
    }
  } else {
    $images_name="";
  }

  $sql = "INSERT INTO tbl_category SET
    title='$title',
    image_name='$images_name',
    active='$active'";

  $res = mysqli_query($conn, $sql);

  if($res){
    $_SESSION['add'] = "<div class='success'>Category Added Successfully!</div>";
  } else {
    $_SESSION['add'] = "<div class='error'>Failed to Add Category.</div>";
  }

  header('location: manage-category.php');
}
?>