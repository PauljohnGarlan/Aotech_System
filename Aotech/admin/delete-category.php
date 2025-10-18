<?php
include('../config/constant.php');

// Check if user is logged in
if(!isset($_SESSION['user']) || $_SESSION['user'] == 'Guest'){
    header('location: login.php');
    exit();
}

if(isset($_GET['id']) && isset($_GET['image_name'])){
  $id=$_GET['id'];
  $image_name=$_GET['image_name'];

  // Check if category has food items
  $check_sql = "SELECT COUNT(*) as food_count FROM tbl_managefood WHERE category_id = $id";
  $check_res = mysqli_query($conn, $check_sql);
  $check_row = mysqli_fetch_assoc($check_res);
  
  if($check_row['food_count'] > 0) {
    $_SESSION['delete'] = "<div class='error'>Cannot delete category! There are food items associated with this category.</div>";
    header('location: manage-category.php');
    exit();
  }

  if($image_name!=""){
    $path="../images/category/".$image_name;
    if(file_exists($path)){
      unlink($path);
    }
  }

  $sql="DELETE FROM tbl_category WHERE id=$id";
  $res=mysqli_query($conn,$sql);

  if($res){
    $_SESSION['delete']="<div class='success'>Category Deleted Successfully!</div>";
  } else {
    $_SESSION['delete']="<div class='error'>Failed to Delete Category.</div>";
  }

  header('location: manage-category.php');
} else {
  header('location: manage-category.php');
}
?>
