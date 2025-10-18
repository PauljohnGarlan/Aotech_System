<?php include_once('partials/menu.php'); ?>
<div class="main-content">
    <div class="wrapper">
        <h1><i class="fas fa-chart-bar"></i> STOCK REPORT</h1>
        <br />
        
        <div class="report-actions">
            <a href="<?php echo SITEURL; ?>admin/inventory.php" class="btn-primary">
                <i class="fas fa-arrow-left"></i> Back to Inventory
            </a>
            <a href="#" onclick="window.print()" class="btn-secondary">
                <i class="fas fa-print"></i> Print Report
            </a>
        </div>

        <div class="report-sections">
            <!-- Low Stock Alert -->
            <div class="report-section">
                <h3><i class="fas fa-exclamation-triangle"></i> Low Stock Items (Need Reorder)</h3>
                <?php
                include_once('../config/constant.php');
                $low_sql = "SELECT * FROM tbl_food WHERE current_stock <= min_stock AND active='Yes' ORDER BY current_stock ASC";
                $low_res = mysqli_query($conn, $low_sql);
                
                if (mysqli_num_rows($low_res) > 0) {
                    echo "<div class='alert-table'>";
                    echo "<table class='tbl-full'>";
                    echo "<tr><th>Item Name</th><th>Current Stock</th><th>Min Stock</th><th>Status</th><th>Action</th></tr>";
                    
                    while ($row = mysqli_fetch_assoc($low_res)) {
                        $status = $row['current_stock'] == 0 ? "Out of Stock" : "Low Stock";
                        $class = $row['current_stock'] == 0 ? "out-of-stock" : "low-stock";
                        
                        echo "<tr>";
                        echo "<td><strong>{$row['title']}</strong></td>";
                        echo "<td><span class='stock-badge $class'>{$row['current_stock']} pcs</span></td>";
                        echo "<td>{$row['min_stock']} pcs</td>";
                        echo "<td><span class='status-$class'>$status</span></td>";
                        echo "<td><a href='".SITEURL."admin/adjust-stock.php?id={$row['id']}' class='btn-warning'><i class='fas fa-edit'></i> Restock</a></td>";
                        echo "</tr>";
                    }
                    echo "</table></div>";
                } else {
                    echo "<div class='success-message'><i class='fas fa-check-circle'></i> All items have sufficient stock!</div>";
                }
                ?>
            </div>

            <!-- Stock Overview -->
            <div class="report-section">
                <h3><i class="fas fa-chart-pie"></i> Stock Overview</h3>
                <div class="overview-cards">
                    <?php
                    $total_items = mysqli_query($conn, "SELECT COUNT(*) as total FROM tbl_food")->fetch_assoc()['total'];
                    $in_stock = mysqli_query($conn, "SELECT COUNT(*) as instock FROM tbl_food WHERE current_stock > min_stock")->fetch_assoc()['instock'];
                    $low_stock = mysqli_query($conn, "SELECT COUNT(*) as low FROM tbl_food WHERE current_stock <= min_stock AND current_stock > 0")->fetch_assoc()['low'];
                    $out_stock = mysqli_query($conn, "SELECT COUNT(*) as out FROM tbl_food WHERE current_stock = 0")->fetch_assoc()['out'];
                    ?>
                    
                    <div class="overview-card good">
                        <i class="fas fa-check-circle"></i>
                        <div class="overview-info">
                            <h4><?php echo $in_stock; ?></h4>
                            <p>Good Stock</p>
                        </div>
                    </div>
                    
                    <div class="overview-card warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <div class="overview-info">
                            <h4><?php echo $low_stock; ?></h4>
                            <p>Low Stock</p>
                        </div>
                    </div>
                    
                    <div class="overview-card danger">
                        <i class="fas fa-times-circle"></i>
                        <div class="overview-info">
                            <h4><?php echo $out_stock; ?></h4>
                            <p>Out of Stock</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.report-actions {
    margin: 20px 0;
    display: flex;
    gap: 10px;
}

.report-sections {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.report-section {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.report-section h3 {
    color: #2c3e50;
    margin-bottom: 20px;
    border-bottom: 2px solid #3498db;
    padding-bottom: 10px;
}

.alert-table {
    overflow-x: auto;
}

.stock-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    color: white;
}

.stock-badge.low-stock { background: #f39c12; }
.stock-badge.out-of-stock { background: #e74c3c; }

.status-low-stock { color: #f39c12; font-weight: 600; }
.status-out-of-stock { color: #e74c3c; font-weight: 600; }

.success-message {
    background: #d4edda;
    color: #155724;
    padding: 15px;
    border-radius: 5px;
    text-align: center;
}

.overview-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.overview-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    border-radius: 10px;
    color: white;
}

.overview-card.good { background: linear-gradient(135deg, #27ae60, #2ecc71); }
.overview-card.warning { background: linear-gradient(135deg, #f39c12, #f1c40f); }
.overview-card.danger { background: linear-gradient(135deg, #e74c3c, #c0392b); }

.overview-card i {
    font-size: 40px;
    opacity: 0.9;
}

.overview-info h4 {
    margin: 0;
    font-size: 32px;
    font-weight: bold;
}

.overview-info p {
    margin: 5px 0 0 0;
    opacity: 0.9;
}

@media print {
    .report-actions, .menu, .footer {
        display: none;
    }
    
    .report-section {
        box-shadow: none;
        border: 1px solid #ddd;
    }
}
</style>

<?php include_once("partials/footer.php"); ?>