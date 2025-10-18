<?php 
include('../config/constant.php'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Food - Food Inventory System</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <div class="sidebar">
    <div class="logo">
      <i class="fas fa-utensils"></i>
      <h2>Update Food</h2>
    </div>
    <div class="menu">
      <ul>
        <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="manage-admin.php"><i class="fas fa-users-cog"></i> Admin</a></li>
        <li><a href="manage-category.php"><i class="fas fa-tags"></i> Categories</a></li>
        <li><a href="manage-food.php"><i class="fas fa-hamburger"></i> Food Items</a></li>
        <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout (<?php echo isset($_SESSION['user']) ? $_SESSION['user'] : 'Admin'; ?>)</a></li>
      </ul>
    </div>
  </div>

  <div class="main">
    <div class="main-content">
      <div class="wrapper">
        <br>

        <?php
          if(isset($_GET['id'])){
            $id = mysqli_real_escape_string($conn, $_GET['id']);
            $sql="SELECT * FROM tbl_managefood WHERE id=$id";
            $res=mysqli_query($conn, $sql);
            
            if($res && mysqli_num_rows($res) == 1){
              $row=mysqli_fetch_assoc($res);
              $title=$row['title'];
              $description=$row['description'];
              $price=$row['price'];
              $category_id=$row['category_id'];
              $quantity=$row['quantity'];
              $active=$row['active'];
            } else {
              $_SESSION['update'] = "<div class='error'>Food not found.</div>";
              header('location:'.SITEURL.'admin/manage-food.php');
              exit();
            }
          } else {
            header('location:'.SITEURL.'admin/manage-food.php');
            exit();
          }
        ?>

        <form action="" method="POST">
          <table class="tbl-30">
            <tr>
              <td>Title:</td>
              <td><input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required></td>
            </tr>

            <tr>
              <td>Description:</td>
              <td><textarea name="description" cols="30" rows="5"><?php echo htmlspecialchars($description); ?></textarea></td>
            </tr>

            <tr>
              <td>Price:</td>
              <td><input type="number" name="price" step="0.01" value="<?php echo $price; ?>" required></td>
            </tr>

            <tr>
              <td>Quantity:</td>
              <td><input type="number" name="quantity" value="<?php echo $quantity; ?>" required></td>
            </tr>

            <tr>
              <td>Category:</td>
              <td>
                <select name="category" required>
                  <?php
                    $sql2 = "SELECT * FROM tbl_category WHERE active='Yes'";
                    $res2 = mysqli_query($conn, $sql2);
                    if($res2){
                      while($row2=mysqli_fetch_assoc($res2)){
                        $selected = ($category_id == $row2['id']) ? 'selected' : '';
                        echo "<option value='".$row2['id']."' $selected>".$row2['title']."</option>";
                      }
                    }
                  ?>
                </select>
              </td>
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
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input type="submit" name="submit" value="Update Food" class="btn-secondary">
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
  $id = mysqli_real_escape_string($conn, $_POST['id']);
  $title = mysqli_real_escape_string($conn, $_POST['title']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $price = mysqli_real_escape_string($conn, $_POST['price']);
  $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
  $category = mysqli_real_escape_string($conn, $_POST['category']);
  $active = mysqli_real_escape_string($conn, $_POST['active']);

  $sql3="UPDATE tbl_managefood SET
    title='$title',
    description='$description',
    price=$price,
    category_id=$category,
    quantity=$quantity,
    active='$active'
    WHERE id=$id";

  $res3=mysqli_query($conn,$sql3);

  if($res3){
    $_SESSION['update']="<div class='success'>Food Updated Successfully!</div>";
  } else {
    $_SESSION['update']="<div class='error'>Failed to Update Food.</div>";
  }

  header('location:'.SITEURL.'admin/manage-food.php');
  exit();
}