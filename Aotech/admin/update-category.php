<?php 
include('../config/constant.php');

// Check if user is logged in
if(!isset($_SESSION['user']) || $_SESSION['user'] == 'Guest'){
    header('location: login.php');
    exit();
}

// Get category data
if(isset($_GET['id'])){
  $id=$_GET['id'];
  $sql="SELECT * FROM tbl_category WHERE id=$id";
  $res=mysqli_query($conn, $sql);
  
  if($res && mysqli_num_rows($res) == 1){
    $row=mysqli_fetch_assoc($res);
    $title=$row['title'];
    $current_image=$row['image_name'];
    $active=$row['active'];
  } else {
    header('location: manage-category.php');
    exit();
  }
} else {
  header('location: manage-category.php');
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Category - Food Inventory System</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <div class="sidebar">
    <div class="logo">
      <i class="fas fa-utensils"></i>
      <h2>Update Category</h2>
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
        <h1>Update Category</h1>
        <br>

        <form action="" method="POST" enctype="multipart/form-data">
          <table class="tbl-30">
            <tr>
              <td>Title:</td>
              <td><input type="text" name="title" value="<?php echo $title; ?>" required></td>
            </tr>

            <tr>
              <td>Current Image:</td>
              <td>
                <?php
                  if($current_image!=""){
                    echo "<img src='".SITEURL."images/category/".$current_image."' width='100px'>";
                  } else {
                    echo "<div class='error'>No image uploaded.</div>";
                  }
                ?>
              </td>
            </tr>

            <tr>
              <td>New Image:</td>
              <td><input type="file" name="image"></td>
            </tr>

            <tr>
              <td>Active:</td>
              <td>
                <input type="radio" name="active" value="Yes" <?php if($active=='Yes') echo 'checked'; ?>> Yes
                <input type="radio" name="active" value="No" <?php if($active=='No') echo 'checked'; ?>> No
              </td>
            </tr>

            <tr>
              <td colspan="2">
                <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input type="submit" name="submit" value="Update Category" class="btn-secondary">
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
  $id=$_POST['id'];
  $title=$_POST['title'];
  $current_image=$_POST['current_image'];
  $active=$_POST['active'];

  // Handle new image
  if(isset($_FILES['image']['name']) && $_FILES['image']['name']!=""){
    $image_name=$_FILES['image']['name'];
    $ext=end(explode('.', $image_name));
    $image_name="Category_".rand(000,999).'.'.$ext;
    $source=$_FILES['image']['tmp_name'];
    $dest="../images/category/".$image_name;
    $upload=move_uploaded_file($source,$dest);

    if($upload==false){
      $_SESSION['update']="<div class='error'>Failed to upload new image.</div>";
      header('location: manage-category.php');
      die();
    }

    if($current_image!=""){
      $remove_path="../images/category/".$current_image;
      unlink($remove_path);
    }
  } else {
    $image_name=$current_image;
  }

  $sql2="UPDATE tbl_category SET
    title='$title',
    image_name='$image_name',
    active='$active'
    WHERE id=$id";

  $res2=mysqli_query($conn,$sql2);

  if($res2){
    $_SESSION['update']="<div class='success'>Category Updated Successfully!</div>";
  } else {
    $_SESSION['update']="<div class='error'>Failed to Update Category.</div>";
  }

  header('location: manage-category.php');
}
?>
