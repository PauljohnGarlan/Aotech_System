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
    <title>Reports - Food Inventory System</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <h1>Inventory Reports & Analytics</h1>
                <br>

                <?php 
                if(isset($_SESSION['report'])){ echo $_SESSION['report']; unset($_SESSION['report']); }
                if(isset($_SESSION['stock'])){ echo $_SESSION['stock']; unset($_SESSION['stock']); }
                ?>
                <!-- Summary Cards -->
                <div class="report-cards">
                    <div class="report-card">
                        <i class="fas fa-utensils" style="font-size: 2em; margin-bottom: 15px;"></i>
                        <h3>Total Food Items</h3>
                        <p>
                            <?php
                            $sql = "SELECT COUNT(*) as total FROM tbl_managefood"; // Changed from tbl_managefood
                            $res = mysqli_query($conn, $sql);
                            if($res) {
                                $row = mysqli_fetch_assoc($res);
                                echo $row['total'];
                            } else {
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
                            $sql = "SELECT COUNT(*) as total FROM tbl_category";
                            $res = mysqli_query($conn, $sql);
                            if($res) {
                                $row = mysqli_fetch_assoc($res);
                                echo $row['total'];
                            } else {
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
                            $sql = "SELECT COUNT(*) as total FROM tbl_managefood WHERE stock < 10 AND stock > 0"; // Changed from tbl_managefood
                            $res = mysqli_query($conn, $sql);
                            if($res) {
                                $row = mysqli_fetch_assoc($res);
                                echo $row['total'];
                            } else {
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
                            $sql = "SELECT COUNT(*) as total FROM tbl_managefood WHERE stock = 0"; // Changed from tbl_managefood
                            $res = mysqli_query($conn, $sql);
                            if($res) {
                                $row = mysqli_fetch_assoc($res);
                                echo $row['total'];
                            } else {
                                echo "0";
                            }
                            ?>
                        </p>
                    </div>
                </div>

                <!-- Sales Summary - COMMENTED OUT SINCE tbl_orders DOESN'T EXIST -->
                <!--
                <div class="report-cards">
                    <div class="report-card">
                        <i class="fas fa-shopping-cart" style="font-size: 2em; margin-bottom: 15px;"></i>
                        <h3>Total Orders</h3>
                        <p>
                            <?php
                            /*
                            $sql = "SELECT COUNT(*) as total FROM tbl_orders";
                            $res = mysqli_query($conn, $sql);
                            if($res) {
                                $row = mysqli_fetch_assoc($res);
                                echo $row['total'];
                            } else {
                                echo "0";
                            }
                            */
                            ?>
                        </p>
                    </div>

                    <div class="report-card">
                        <i class="fas fa-money-bill-wave" style="font-size: 2em; margin-bottom: 15px;"></i>
                        <h3>Total Sales</h3>
                        <p>
                            <?php
                            /*
                            $sql = "SELECT SUM(total_amount) as total FROM tbl_orders WHERE status = 'completed'";
                            $res = mysqli_query($conn, $sql);
                            if($res) {
                                $row = mysqli_fetch_assoc($res);
                                echo '₱' . number_format($row['total'] ?: 0, 2);
                            } else {
                                echo "₱0.00";
                            }
                            */
                            ?>
                        </p>
                    </div>

                    <div class="report-card">
                        <i class="fas fa-clock" style="font-size: 2em; margin-bottom: 15px;"></i>
                        <h3>Pending Orders</h3>
                        <p>
                            <?php
                            /*
                            $sql = "SELECT COUNT(*) as total FROM tbl_orders WHERE status = 'pending'";
                            $res = mysqli_query($conn, $sql);
                            if($res) {
                                $row = mysqli_fetch_assoc($res);
                                echo $row['total'];
                            } else {
                                echo "0";
                            }
                            */
                            ?>
                        </p>
                    </div>

                    <div class="report-card">
                        <i class="fas fa-check-circle" style="font-size: 2em; margin-bottom: 15px;"></i>
                        <h3>Completed Orders</h3>
                        <p>
                            <?php
                            /*
                            $sql = "SELECT COUNT(*) as total FROM tbl_orders WHERE status = 'completed'";
                            $res = mysqli_query($conn, $sql);
                            if($res) {
                                $row = mysqli_fetch_assoc($res);
                                echo $row['total'];
                            } else {
                                echo "0";
                            }
                            */
                            ?>
                        </p>
                    </div>
                </div>
                -->

                <br><br>

                <!-- Charts Section -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                    <!-- Stock Distribution Chart -->
                    <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <h3><i class="fas fa-chart-pie"></i> Stock Distribution</h3>
                        <canvas id="stockChart" width="400" height="300"></canvas>
                    </div>

                    <!-- Sales Chart - COMMENTED OUT SINCE tbl_orders DOESN'T EXIST -->
                    <!--
                    <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <h3><i class="fas fa-chart-line"></i> Recent Sales</h3>
                        <canvas id="salesChart" width="400" height="300"></canvas>
                    </div>
                    -->
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions">
                    <a href="manage-food.php?filter=low_stock" class="quick-action-btn">
                        <i class="fas fa-exclamation-triangle"></i>
                        View Low Stock Items
                    </a>
                    <a href="manage-food.php?filter=out_of_stock" class="quick-action-btn">
                        <i class="fas fa-times-circle"></i>
                        View Out of Stock
                    </a>
                    <!--
                    <a href="manage-orders.php" class="quick-action-btn">
                        <i class="fas fa-shopping-cart"></i>
                        View All Orders
                    </a>
                    -->
                    <a href="print-report.php" class="quick-action-btn" target="_blank">
                        <i class="fas fa-print"></i>
                        Print Report
                    </a>
                </div>

                <br><br>

                <!-- Low Stock Alerts -->
                <h2><i class="fas fa-exclamation-triangle"></i> Low Stock Alert (Less than 10 items)</h2>
                <table class="tbl-full">
                    <tr>
                        <th>Food Item</th>
                        <th>Current Stock</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    $sql = "SELECT f.*, c.title as category_title 
                            FROM tbl_managefood f 
                            LEFT JOIN tbl_category c ON f.category_id = c.id 
                            WHERE f.stock < 10 
                            ORDER BY f.stock ASC";
                    $res = mysqli_query($conn, $sql);
                    
                    if($res && mysqli_num_rows($res) > 0){
                        while($row = mysqli_fetch_assoc($res)){
                            $stock_class = $row['stock'] == 0 ? 'quantity-out' : 'quantity-low';
                            $status = $row['stock'] == 0 ? 'Out of Stock' : 'Low Stock';
                            echo "<tr>
                                    <td><strong>{$row['title']}</strong></td>
                                    <td>
                                        <span class='$stock_class'>
                                            {$row['stock']} pcs
                                        </span>
                                    </td>
                                    <td>{$row['category_title']}</td>
                                    <td>₱" . number_format($row['price'], 2) . "</td>
                                    <td>$status</td>
                                    <td>
                                        <a href='update-stock.php?id={$row['id']}' class='btn-warning'>
                                            <i class='fas fa-boxes'></i> Update Stock
                                        </a>
                                    </td>
                                </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='success text-center'><i class='fas fa-check-circle'></i> No low stock items! Great job!</td></tr>";
                    }
                    ?>
                </table>

                <br><br>

                <!-- Stock Distribution Table -->
                <h2><i class="fas fa-chart-pie"></i> Stock Distribution Analysis</h2>
                <table class="tbl-full">
                    <tr>
                        <th>Stock Level</th>
                        <th>Number of Items</th>
                        <th>Percentage</th>
                        <th>Status</th>
                    </tr>
                    <?php
                    // Get total items
                    $total_sql = "SELECT COUNT(*) as total FROM tbl_managefood";
                    $total_res = mysqli_query($conn, $total_sql);
                    $total_row = mysqli_fetch_assoc($total_res);
                    $total_items = $total_row['total'];
                    
                    if($total_items > 0) {
                        // Out of stock
                        $out_sql = "SELECT COUNT(*) as count FROM tbl_managefood WHERE stock = 0";
                        $out_res = mysqli_query($conn, $out_sql);
                        $out_row = mysqli_fetch_assoc($out_res);
                        $out_percentage = round(($out_row['count'] / $total_items) * 100, 1);
                        
                        // Low stock (1-9)
                        $low_sql = "SELECT COUNT(*) as count FROM tbl_managefood WHERE stock < 10 AND stock > 0";
                        $low_res = mysqli_query($conn, $low_sql);
                        $low_row = mysqli_fetch_assoc($low_res);
                        $low_percentage = round(($low_row['count'] / $total_items) * 100, 1);
                        
                        // Medium stock (10-49)
                        $medium_sql = "SELECT COUNT(*) as count FROM tbl_managefood WHERE stock >= 10 AND stock < 50";
                        $medium_res = mysqli_query($conn, $medium_sql);
                        $medium_row = mysqli_fetch_assoc($medium_res);
                        $medium_percentage = round(($medium_row['count'] / $total_items) * 100, 1);
                        
                        // High stock (50+)
                        $sql = "SELECT COUNT(*) as count FROM tbl_managefood WHERE stock >= 50";
                        $res = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($res);
                        $percentage = round(($row['count'] / $total_items) * 100, 1);
                        
                        echo "<tr>
                                <td><span class='quantity-out'>Out of Stock (0)</span></td>
                                <td>{$out_row['count']}</td>
                                <td>{$out_percentage}%</td>
                                <td>Critical</td>
                            </tr>
                            <tr>
                                <td><span class='quantity-low'>Low Stock (1-9)</span></td>
                                <td>{$low_row['count']}</td>
                                <td>{$low_percentage}%</td>
                                <td>Need Restock</td>
                            </tr>
                            <tr>
                                <td><span class='quantity-medium'>Medium Stock (10-49)</span></td>
                                <td>{$medium_row['count']}</td>
                                <td>{$medium_percentage}%</td>
                                <td>Good</td>
                            </tr>
                            <tr>
                                <td><span class='quantity-high'>High Stock (50+)</span></td>
                                <td>{$row['count']}</td>
                                <td>{$percentage}%</td>
                                <td>Excellent</td>
                            </tr>";
                    } else {
                        echo "<tr><td colspan='4' class='error text-center'>No food items found.</td></tr>";
                    }
                    ?>
                </table>

                <br><br>

                <!-- Recent Stock Movements -->
                <h2><i class="fas fa-history"></i> Recent Stock Movements</h2>
                <table class="tbl-full">
                    <tr>
                        <th>Food Item</th>
                        <th>Change Type</th>
                        <th>Previous Stock</th>
                        <th>New Stock</th>
                        <th>Quantity Changed</th>
                        <th>Reason</th>
                        <th>Date</th>
                    </tr>
                    <?php
                    // Check if stock_logs table exists
                    $check_table_sql = "SHOW TABLES LIKE 'stock_logs'";
                    $check_table_res = mysqli_query($conn, $check_table_sql);
                    
                    if($check_table_res && mysqli_num_rows($check_table_res) > 0) {
                        $sql = "SELECT sl.*, f.title as food_name 
                                FROM stock_logs sl 
                                LEFT JOIN tbl_food f ON sl.food_id = f.id 
                                ORDER BY sl.created_at DESC 
                                LIMIT 10";
                        $res = mysqli_query($conn, $sql);
                        
                        if($res && mysqli_num_rows($res) > 0){
                            while($row = mysqli_fetch_assoc($res)){
                                $change_type = ucfirst($row['change_type'] ?? 'Unknown');
                                
                                // SAFE CALCULATION: Handle all possible cases
                                if(isset($row['quantity_changed']) && $row['quantity_changed'] != 0) {
                                    $quantity_changed = $row['quantity_changed'];
                                } elseif(isset($row['quantity_changeof']) && $row['quantity_changeof'] != 0) {
                                    $quantity_changed = $row['quantity_changeof'];
                                } else {
                                    // Calculate from stock difference
                                    $previous = $row['previous_stock'] ?? 0;
                                    $new = $row['new_stock'] ?? 0;
                                    $quantity_changed = $new - $previous;
                                }
                                
                                $change_class = $quantity_changed > 0 ? 'quantity-high' : 'quantity-low';
                                $reason = isset($row['reason']) ? htmlspecialchars($row['reason']) : 'N/A';
                                $food_name = $row['food_name'] ?? 'Unknown Item';
                                $previous_stock = $row['previous_stock'] ?? 0;
                                $new_stock = $row['new_stock'] ?? 0;
                                
                                echo "<tr>
                                        <td><strong>$food_name</strong></td>
                                        <td>$change_type</td>
                                        <td>$previous_stock pcs</td>
                                        <td>$new_stock pcs</td>
                                        <td><span class='$change_class'>$quantity_changed pcs</span></td>
                                        <td>$reason</td>
                                        <td>" . date('Y-m-d H:i', strtotime($row['created_at'])) . "</td>
                                    </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='error text-center'>No stock movements recorded.</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='error text-center'>Stock logs table not available.</td></tr>";
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Stock Distribution Chart
        const stockCtx = document.getElementById('stockChart').getContext('2d');
        const stockChart = new Chart(stockCtx, {
            type: 'pie',
            data: {
                labels: ['Out of Stock', 'Low Stock', 'Medium Stock', 'High Stock'],
                datasets: [{
                    data: [
                        <?php echo $out_row['count'] ?? 0; ?>,
                        <?php echo $low_row['count'] ?? 0; ?>,
                        <?php echo $medium_row['count'] ?? 0; ?>,
                        <?php echo $high_row['count'] ?? 0; ?>
                    ],
                    backgroundColor: [
                        '#95a5a6',
                        '#e74c3c',
                        '#f39c12',
                        '#2ecc71'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Sales Chart - COMMENTED OUT SINCE tbl_orders DOESN'T EXIST
        /*
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(salesCtx, {
            type: 'bar',
            data: {
                labels: ['Today', 'Yesterday', 'This Week', 'This Month'],
                datasets: [{
                    label: 'Sales (₱)',
                    data: [0, 0, 0, 0], // Placeholder data
                    backgroundColor: '#3498db'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        */
    </script>
</body>
</html>