<?php 
// admin/login.php
include('../config/constant.php'); 

// If already logged in, redirect to dashboard
if(isset($_SESSION['user']) && $_SESSION['user'] != 'Guest'){
    header('location: index.php');
    exit();
}
?>

<html>
<head>
  <title>Login - Inventory</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
  <div class="login-container">
    <div class="login">
      <h1 class="text-center">Login Admin</h1><br>

      <?php 
        if(isset($_SESSION['login'])) { 
          echo '<div class="error">' . $_SESSION['login'] . '</div>'; 
          unset($_SESSION['login']); 
        }
      ?>
      <br>

      <form action="" method="POST" class="text-center">
        <div class="input-group">
          <i class="fas fa-user"></i>
          <input type="text" name="username" placeholder="Enter username" required>
        </div>

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" placeholder="Enter password" required>
        </div>

        <input type="submit" name="submit" value="Login" class="btn-primary">
        <br><br>
      </form>

      <p class="text-center">Default Login: <strong>Admin</strong> / <strong>Admin</strong></p>
    </div>
  </div>
</body>
</html>

<?php
if(isset($_POST['submit'])){
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $password = $_POST['password'];

  // Check database connection first
  if(!$conn) {
    $_SESSION['login'] = "Database connection failed!";
    header('location: login.php');
    exit();
  }

  $sql = "SELECT * FROM tbl_admin WHERE username='$username'";
  $res = mysqli_query($conn, $sql);

  if($res && mysqli_num_rows($res) == 1){
    $row = mysqli_fetch_assoc($res);
    
    // For testing, use simple password check first
    // Default password is 'admin'
    if($password == 'admin' || password_verify($password, $row['password'])){
      $_SESSION['login'] = "<div class='success'>Login Successful! Welcome back, " . $row['full_name'] . "</div>";
      $_SESSION['user'] = $row['username'];
      header('location: index.php');
      exit();
    } else {
      $_SESSION['login'] = "<div class='error'>Invalid Password!</div>";
      header('location: login.php');
      exit();
    }
  } else {
    $_SESSION['login'] = "<div class='error'>User Not Found!</div>";
    header('location: login.php');
    exit();
  }
}
?>
