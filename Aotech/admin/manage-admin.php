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
    <title>Manage Admin - Inventory System</title>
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
          <li class="active"><a href="manage-admin.php"><i class="fas fa-users-cog"></i> Admin</a></li>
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
          <h1>Manage Admin</h1>
          <br><br>

          <?php 
            if(isset($_SESSION['add'])){
              echo $_SESSION['add']; 
              unset($_SESSION['add']);
            }
            if(isset($_SESSION['delete'])){
              echo $_SESSION['delete']; 
              unset($_SESSION['delete']);
            }
            if(isset($_SESSION['update'])){
              echo $_SESSION['update']; 
              unset($_SESSION['update']);
            }
          ?>
          <br><br>

          <a href="add-admin.php" class="btn-primary"><i class="fas fa-plus"></i> Add Admin</a>
          <br><br>

          <table class="tbl-full">
            <tr>
              <th>ID</th>
              <th>Full Name</th>
              <th>Username</th>
              <th>Role</th>
              <th>Actions</th>
            </tr>

            <?php
              $sql = "SELECT * FROM tbl_admin";
              $res = mysqli_query($conn, $sql);

              if($res){
                $count = mysqli_num_rows($res);
                $sn=1;

                if($count>0){
                  while($rows=mysqli_fetch_assoc($res)){
                    $id=$rows['id'];
                    $full_name=$rows['full_name'];
                    $username=$rows['username'];
                    $role=$rows['role'];
                    ?>
                    <tr>
                      <td><?php echo $sn++; ?>.</td>
                      <td><?php echo $full_name; ?></td>
                      <td><?php echo $username; ?></td>
                      <td>
                        <span class="<?php echo $role == 'Super Admin' ? 'quantity-high' : 'quantity-medium'; ?>">
                          <?php echo $role; ?>
                        </span>
                      </td>
                      <td>
                        <a href="update-admin.php?id=<?php echo $id; ?>" class="btn-secondary"><i class="fas fa-edit"></i> Update</a>
                        <?php if($username != 'admin'): ?>
                          <a href="delete-admin.php?id=<?php echo $id; ?>" class="btn-danger" onclick="return confirm('Are you sure?');"><i class="fas fa-trash"></i> Delete</a>
                        <?php endif; ?>
                      </td>
                    </tr>
                    <?php
                  }
                } else {
                  echo "<tr><td colspan='5' class='error text-center'>No Admins Added Yet.</td></tr>";
                }
              } else {
                echo "<tr><td colspan='5' class='error text-center'>Failed to load admins.</td></tr>";
              }
            ?>
          </table>
        </div>
      </div>
    </div>
  </body>
  </html>