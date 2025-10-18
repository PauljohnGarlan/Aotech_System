<?php 
include('../config/constant.php');

// Check if user is logged in
if(!isset($_SESSION['user']) || $_SESSION['user'] == 'Guest'){
    header('location: login.php');
    exit();
}

// Get admin data
if(isset($_GET['id'])){
  $id = $_GET['id'];
  $sql = "SELECT * FROM tbl_admin WHERE id=$id";
  $res = mysqli_query($conn, $sql);
  
  if($res && mysqli_num_rows($res) == 1){
    $row = mysqli_fetch_assoc($res);
    $full_name = $row['full_name'];
    $username = $row['username'];
    $role = $row['role'];
  } else {
    header('location: manage-admin.php');
    exit();
  }
} else {
  header('location: manage-admin.php');
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Admin - Food Inventory System</title>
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
        <h1>Update Admin</h1>
        <br>

        <form action="" method="POST">
          <table class="tbl-30">
            <tr>
              <td>Full Name:</td>
              <td><input type="text" name="full_name" value="<?php echo $full_name; ?>" required></td>
            </tr>
            <tr>
              <td>Username:</td>
              <td><input type="text" name="username" value="<?php echo $username; ?>" required></td>
            </tr>
            <tr>
              <td>Role:</td>
              <td>
                <select name="role" class="form-control">
                  <option value="Admin" <?php echo $role == 'Admin' ? 'selected' : ''; ?>>Admin</option>
                  <option value="Super Admin" <?php echo $role == 'Super Admin' ? 'selected' : ''; ?>>Super Admin</option>
                </select>
              </td>
            </tr>
            <tr>
              <td colspan="2">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input type="submit" name="submit" value="Update Admin" class="btn-secondary">
                <a href="manage-admin.php" class="btn-danger" style="padding: 12px 25px; text-decoration: none;">Cancel</a>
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
  $id = $_POST['id'];
  $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $role = mysqli_real_escape_string($conn, $_POST['role']);

  $sql = "UPDATE tbl_admin SET
          full_name='$full_name',
          username='$username',
          role='$role'
          WHERE id=$id";

  $res = mysqli_query($conn, $sql);

  if($res){
    $_SESSION['update']="<div class='success'>Admin Updated Successfully!</div>";
  } else {
    $_SESSION['update']="<div class='error'>Failed to Update Admin.</div>";
  }

  header('location: manage-admin.php');
}
?>
