<?php 
// admin/index.php
include('../config/constant.php');

// Check if user is logged in, if not redirect to login
if(!isset($_SESSION['user']) || $_SESSION['user'] == 'Guest'){
    header('location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Food Inventory System</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <div class="sidebar">
    <div class="logo">
      <i class="fas fa-utensils"></i>
      <h2>Inventory</h2>
    </div>
    <div class="menu">
      <ul>
        <li class="active"><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="manage-admin.php"><i class="fas fa-users-cog"></i> Admin</a></li>
        <li><a href="manage-category.php"><i class="fas fa-tags"></i> Categories</a></li>
        <li><a href="manage-food.php"><i class="fas fa-hamburger"></i> Food Items</a></li>
        <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      </ul>
    </div>
  </div>

  <div class="main">
    <div class="main-content">
      <div class="wrapper">
        <h1>Dashboard Overview</h1>
        <br>

        <?php 
          if(isset($_SESSION['login'])) { 
            echo '<div class="success">' . $_SESSION['login'] . '</div>'; 
            unset($_SESSION['login']); 
          } 
        ?>

        <div class="report-cards">
          <div class="report-card">
            <i class="fas fa-utensils" style="font-size: 2em; margin-bottom: 15px;"></i>
            <h3>Total Food Items</h3>
            <p>
              <?php
                try {
                  $sql = "SELECT COUNT(*) as total FROM tbl_food";
                  $res = mysqli_query($conn, $sql);
                  if($res) {
                    $row = mysqli_fetch_assoc($res);
                    echo $row['total'];
                  } else {
                    echo "0";
                  }
                } catch (Exception $e) {
                  echo "0";
                }
              ?>
            </p>
          </div>

          <div class="report-card">
            <i class="fas fa-tags" style="font-size: 2em; margin-bottom: 15px;"></i>
            <h3>Total Categories</h3>
            <p>
              <?php
                try {
                  $sql = "SELECT COUNT(*) as total FROM tbl_category";
                  $res = mysqli_query($conn, $sql);
                  if($res) {
                    $row = mysqli_fetch_assoc($res);
                    echo $row['total'];
                  } else {
                    echo "0";
                  }
                } catch (Exception $e) {
                  echo "0";
                }
              ?>
            </p>
          </div>

          <div class="report-card">
            <i class="fas fa-exclamation-triangle" style="font-size: 2em; margin-bottom: 15px;"></i>
            <h3>Low Stock Items</h3>
            <p>
              <?php
                try {
                  $sql = "SELECT COUNT(*) as total FROM tbl_food WHERE stock < 10 AND stock > 0";
                  $res = mysqli_query($conn, $sql);
                  if($res) {
                    $row = mysqli_fetch_assoc($res);
                    echo $row['total'];
                  } else {
                    echo "0";
                  }
                } catch (Exception $e) {
                  echo "0";
                }
              ?>
            </p>
          </div>

          <div class="report-card">
            <i class="fas fa-times-circle" style="font-size: 2em; margin-bottom: 15px;"></i>
            <h3>Out of Stock</h3>
            <p>
              <?php
                try {
                  $sql = "SELECT COUNT(*) as total FROM tbl_food WHERE stock = 0";
                  $res = mysqli_query($conn, $sql);
                  if($res) {
                    $row = mysqli_fetch_assoc($res);
                    echo $row['total'];
                  } else {
                    echo "0";
                  }
                } catch (Exception $e) {
                  echo "0";
                }
              ?>
            </p>
          </div>
        </div>

        <br><br>

        <!-- Quick Actions -->
        <div class="quick-actions">
          <a href="manage-food.php" class="quick-action-btn">
            <i class="fas fa-hamburger"></i>
            Manage Food Items
          </a>
          <a href="manage-category.php" class="quick-action-btn">
            <i class="fas fa-tags"></i>
            Manage Categories
          </a>
          <a href="add-food.php" class="quick-action-btn">
            <i class="fas fa-plus-circle"></i>
            Add New Food
          </a>
          <a href="reports.php" class="quick-action-btn">
            <i class="fas fa-chart-bar"></i>
            View Reports
          </a>
        </div>

        <br><br>

        <h2><i class="fas fa-exclamation-triangle"></i> Recent Low Stock Alerts</h2>
        <table class="tbl-full">
          <tr>
            <th>Food Item</th>
            <th>Current Stock</th>
            <th>Category</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
          <?php
            try {
              $sql = "SELECT f.*, c.title as category_title 
                      FROM tbl_food f 
                      LEFT JOIN tbl_category c ON f.category_id = c.id 
                      WHERE f.stock < 10 
                      ORDER BY f.stock ASC 
                      LIMIT 5";
              $res = mysqli_query($conn, $sql);
              
              if($res && mysqli_num_rows($res) > 0){
                while($row = mysqli_fetch_assoc($res)){
                  $stock_class = $row['stock'] == 0 ? 'quantity-out' : 'quantity-low';
                  $status = $row['stock'] == 0 ? 'Out of Stock' : 'Low Stock';
                  echo "<tr>
                          <td><strong>".htmlspecialchars($row['title'])."</strong></td>
                          <td>
                            <span class='$stock_class'>
                              ".$row['stock']." pcs
                            </span>
                          </td>
                          <td>".htmlspecialchars($row['category_title'])."</td>
                          <td>$status</td>
                          <td>
                            <a href='update-stock.php?id=".$row['id']."' class='btn-warning'>
                              <i class='fas fa-boxes'></i> Update Stock
                            </a>
                          </td>
                        </tr>";
                }
              
          ?> 
          <?php
              } else {
                echo "<tr><td colspan='5'>No low stock items found.</td></tr>";
              }
            } catch (Exception $e) {
              echo "<tr><td colspan='5'>No low stock items.</td></tr>";
            }
          ?>
        </table>