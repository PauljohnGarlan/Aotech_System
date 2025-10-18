<?php 
include('../config/constant.php'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Food - Food Inventory System</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    /* Additional styles for quantity display */
    .quantity-high {
      background-color: #d4edda;
      color: #155724;
      padding: 4px 8px;
      border-radius: 4px;
      font-weight: 500;
    }
    
    .quantity-low {
      background-color: #fff3cd;
      color: #856404;
      padding: 4px 8px;
      border-radius: 4px;
      font-weight: 500;
    }
    
    .quantity-out {
      background-color: #f8d7da;
      color: #721c24;
      padding: 4px 8px;
      border-radius: 4px;
      font-weight: 500;
    }
    
    .quantity-indicator {
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    
    .quantity-indicator i {
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <div class="logo">
      <i class="fas fa-utensils"></i>
      <h2>Manage Food</h2>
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
        <h1>Manage Food Items</h1>
        <br>

        <?php 
          if(isset($_SESSION['add'])){ 
            echo '<div class="success">' . $_SESSION['add'] . '</div>'; 
            unset($_SESSION['add']); 
          }
          if(isset($_SESSION['delete'])){ 
            echo '<div class="success">' . $_SESSION['delete'] . '</div>'; 
            unset($_SESSION['delete']); 
          }
          if(isset($_SESSION['update'])){ 
            echo '<div class="success">' . $_SESSION['update'] . '</div>'; 
            unset($_SESSION['update']); 
          }
          if(isset($_SESSION['stock'])){ 
            echo '<div class="success">' . $_SESSION['stock'] . '</div>'; 
            unset($_SESSION['stock']); 
          }
        ?>
        <br>

        <!-- Quick Actions -->
        <div class="quick-actions">
          <a href="add-food.php" class="quick-action-btn">
            <i class="fas fa-plus-circle"></i>
            Add New Food
          </a>
          <a href="reports.php" class="quick-action-btn">
            <i class="fas fa-chart-bar"></i>
            View Reports
          </a>
          <!-- Removed stock-related quick actions -->
        </div>

        <br>

        <!-- Search and Filter -->
        <div class="search-filter">
          <form method="GET" action="">
            <input type="text" name="search" placeholder="Search food items..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <select name="category">
              <option value="">All Categories</option>
              <?php
                $cat_sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                $cat_res = mysqli_query($conn, $cat_sql);
                if($cat_res) {
                  while($cat_row = mysqli_fetch_assoc($cat_res)){
                    $selected = (isset($_GET['category']) && $_GET['category'] == $cat_row['id']) ? 'selected' : '';
                    echo '<option value="'.$cat_row['id'].'" '.$selected.'>'.$cat_row['title'].'</option>';
                  }
                }
              ?>
            </select>
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Search</button>
            <a href="manage-food.php" class="btn-clear">Clear Filters</a>
          </form>
        </div>

        <br>

        <table class="tbl-full">
          <tr>
            <th>ID</th>
            <th>Food Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Category</th>
            <th>Images</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>

          <?php
            // Build query with filters
            $where = "WHERE 1=1";
            
            // Search filter
            if(isset($_GET['search']) && !empty($_GET['search'])) {
                $search = mysqli_real_escape_string($conn, $_GET['search']);
                $where .= " AND (f.title LIKE '%$search%' OR f.description LIKE '%$search%')";
            }
            
            // Category filter
            if(isset($_GET['category']) && !empty($_GET['category'])) {
                $category = mysqli_real_escape_string($conn, $_GET['category']);
                $where .= " AND f.category_id = '$category'";
            }

            // FIXED: Changed tbl_food to tbl_managefood
            $sql = "SELECT f.*, c.title as category_title 
                    FROM tbl_managefood f 
                    LEFT JOIN tbl_category c ON f.category_id = c.id 
                    $where
                    ORDER BY f.id ASC";
                    
            $res = mysqli_query($conn, $sql);
            $sn = 1;

            if($res && mysqli_num_rows($res) > 0){
                while($row = mysqli_fetch_assoc($res)){
                  $id = $row['id'];
                  $title = $row['title'];
                  $price = $row['price'];
                  $quantity = $row['quantity']; // Using quantity field instead of stock
                  $image_name = $row['image_name'];
                  $category_title = $row['category_title'];
                  $active = $row['active'];
                  
                  // Determine quantity status with icons
                  if($quantity == 0) {
                      $quantity_class = 'quantity-out';
                      $quantity_icon = 'fas fa-times-circle';
                      $quantity_text = 'Out of Stock';
                  } elseif($quantity < 10) {
                      $quantity_class = 'quantity-low';
                      $quantity_icon = 'fas fa-exclamation-triangle';
                      $quantity_text = 'Low Stock';
                  } else {
                      $quantity_class = 'quantity-high';
                      $quantity_icon = 'fas fa-check-circle';
                      $quantity_text = 'In Stock';
                  }
                  ?>
                  <tr>
                    <td><?php echo $sn++; ?></td>
                    <td><strong><?php echo htmlspecialchars($title); ?></strong></td>
                    <td>₱<?php echo number_format($price, 2); ?></td>
                    <td>
                      <span class="quantity-indicator <?php echo $quantity_class; ?>">
                        <i class="<?php echo $quantity_icon; ?>"></i>
                        <?php echo $quantity; ?> pcs
                        <span class="quantity-status">(<?php echo $quantity_text; ?>)</span>
                      </span>
                    </td>
                    <td><?php echo htmlspecialchars($category_title); ?></td>
                    <td>
                      <?php
                        if(isset($image_name) && $image_name!=""){
                      ?>
                        <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" width="100px">
                      <?php
                        } else {
                          echo "<div class='error'><i class='fas fa-image'></i> No Image</div>";
                        }
                      ?>
                    </td>
                    <td>
                      <span class="<?php echo $active == 'YES' ? 'quantity-high' : 'quantity-out'; ?>">
                        <?php echo $active; ?>
                      </span>
                    </td>
                    <td>
                      <a href="update-food.php?id=<?php echo $id; ?>" class="btn-secondary">
                        <i class="fas fa-edit"></i> Update
                      </a>
                      <a href="delete-food.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>" class="btn-danger" onclick="return confirm('Are you sure you want to delete this food item?');">
                        <i class="fas fa-trash"></i> Delete
                      </a>
                      <a href="update-stock.php?id=<?php echo $id; ?>" class="btn-warning">
                        <i class="fas fa-box"></i> Stock
                      </a>
                    </td>
                  </tr>
                  <?php
                }
      } else {
        echo "<tr><td colspan='8' class='error text-center'><i class='fas fa-info-circle'></i> No Food Items Found.</td></tr>";
      }
          ?>
        </table>
      </div>
    </div>
  </div>
</body>
</html>