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
  <title>Add Admin - Food Inventory System</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <div class="sidebar">
    <div class="logo">
      <i class="fas fa-utensils"></i>
      <h2>Manage Admin</h2>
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
        <h1>Add Admin</h1>
        <br>

        <?php 
          if(isset($_SESSION['add'])) {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
          }
        ?>

        <form action="" method="POST">
          <table class="tbl-30">
            <tr>
              <td>Full Name:</td>
              <td><input type="text" name="full_name" placeholder="Enter full name" required></td>
            </tr>
            <tr>
              <td>Username:</td>
              <td><input type="text" name="username" placeholder="Your username" required></td>
            </tr>
            <tr>
              <td>Password:</td>
              <td><input type="password" name="password" placeholder="Your password" required></td>
            </tr>
            <tr>
              <td>Role:</td>
              <td>
                <select name="role" class="form-control">
                  <option value="Admin">Admin</option>
                  <option value="Super Admin">Super Admin</option>
                </select>
              </td>
            </tr>
            <tr>
              <td colspan="2">
                <input type="submit" name="submit" value="Add Admin" class="btn-secondary">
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
  $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role = mysqli_real_escape_string($conn, $_POST['role']);

  // Check if username already exists
  $check_sql = "SELECT * FROM tbl_admin WHERE username='$username'";
  $check_res = mysqli_query($conn, $check_sql);
  
  if(mysqli_num_rows($check_res) > 0) {
    $_SESSION['add'] = "<div class='error'>Username already exists!</div>";
    header('location: add-admin.php');
    exit();
  }

  $sql = "INSERT INTO tbl_admin SET
    full_name='$full_name',
    username='$username',
    password='$password',
    role='$role'";

  $res = mysqli_query($conn, $sql);

  if($res){
    $_SESSION['add'] = "<div class='success'>Admin Added Successfully!</div>";
  } else {
    $_SESSION['add'] = "<div class='error'>Failed to Add Admin.</div>";
  }

  header('location: manage-admin.php');
}
?>
<?php include('partials/footer.php'); ?>