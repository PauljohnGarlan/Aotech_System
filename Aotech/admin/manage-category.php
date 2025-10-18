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
  <title>Manage Categories - Inventory System</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <div class="sidebar">
    <div class="logo">
      <i class="fas fa-utensils"></i>
      <h2>Manage Categories</h2>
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
        <h1>Manage Categories</h1>
        <br>

        <?php 
          if(isset($_SESSION['add'])){ echo $_SESSION['add']; unset($_SESSION['add']); }
          if(isset($_SESSION['delete'])){ echo $_SESSION['delete']; unset($_SESSION['delete']); }
          if(isset($_SESSION['update'])){ echo $_SESSION['update']; unset($_SESSION['update']); }
        ?>
        <br>

        <a href="add-category.php" class="btn-primary"><i class="fas fa-plus"></i> Add Category</a>
        <br><br>

        <table class="tbl-full">
          <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Image</th>
            <th>Active</th>
            <th>Actions</th>
          </tr>

          <?php
            $sql = "SELECT * FROM tbl_category ORDER BY id DESC";
            $res = mysqli_query($conn, $sql);
            $sn = 1;

            if($res){
              $count = mysqli_num_rows($res);
              if($count>0){
                while($row=mysqli_fetch_assoc($res)){
                  $id=$row['id'];
                  $title=$row['title'];
                  $image_name=$row['image_name'];
                  $active=$row['active'];
                  ?>
                  <tr>
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo $title; ?></td>
                    <td>
                      <?php
                        if($image_name!=""){
                          ?>
                          <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" width="100px">
                          <?php
                        } else {
                          echo "<div class='error'><i class='fas fa-image'></i> No Image</div>";
                        }
                      ?>
                    </td>
                    <td>
                      <span class="<?php echo $active == 'Yes' ? 'quantity-high' : 'quantity-out'; ?>">
                        <?php echo $active; ?>
                      </span>
                    </td>
                    <td>
                      <a href="update-category.php?id=<?php echo $id; ?>" class="btn-secondary"><i class="fas fa-edit"></i> Update</a>
                      <a href="delete-category.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>" class="btn-danger" onclick="return confirm('Delete this category?');"><i class="fas fa-trash"></i> Delete</a>
                    </td>
                  </tr>
                  <?php
                }
              } else {
                echo "<tr><td colspan='5' class='error text-center'>No Categories Added.</td></tr>";
              }
            }
          ?>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
