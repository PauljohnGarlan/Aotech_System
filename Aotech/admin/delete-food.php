<?php
include('../config/constant.php');

if(isset($_GET['id']) && isset($_GET['image_name'])){
  $id=$_GET['id'];
  $image_name=$_GET['image_name'];

  if($image_name!=""){
    $path="../images/food/".$image_name;
    if(file_exists($path)){
      unlink($path);
    }
  }

  $sql="DELETE FROM tbl_managefood WHERE id=$id";
  $res=mysqli_query($conn,$sql);

  if($res==TRUE){
    $_SESSION['delete']="<div class='success'>Food Deleted Successfully!</div>";
  } else {
    $_SESSION['delete']="<div class='error'>Failed to Delete Food.</div>";
  }

  header('location:'.SITEURL.'admin/manage-food.php');
} else {
  header('location:'.SITEURL.'admin/manage-food.php');
}
?>
