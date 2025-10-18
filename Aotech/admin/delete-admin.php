<?php
include('../config/constant.php');

// Check if user is logged in
if(!isset($_SESSION['user']) || $_SESSION['user'] == 'Guest'){
    header('location: login.php');
    exit();
}

if(isset($_GET['id'])){
  $id = $_GET['id'];
  
  // Prevent deleting the main admin account
  $check_sql = "SELECT username FROM tbl_admin WHERE id=$id";
  $check_res = mysqli_query($conn, $check_sql);
  $admin_data = mysqli_fetch_assoc($check_res);
  
  if($admin_data['username'] == 'admin') {
    $_SESSION['delete'] = "<div class='error'>Cannot delete the main administrator account!</div>";
    header('location: manage-admin.php');
    exit();
  }
  
  $sql = "DELETE FROM tbl_admin WHERE id=$id";
  $res = mysqli_query($conn, $sql);

  if($res){
    $_SESSION['delete'] = "<div class='success'>Admin Deleted Successfully!</div>";
  } else {
    $_SESSION['delete'] = "<div class='error'>Failed to Delete Admin.</div>";
  }

  header('location: manage-admin.php');
} else {
  header('location: manage-admin.php');
}
?>
<?php include('partials/footer.php'); ?>