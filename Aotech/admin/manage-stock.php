<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Manage Stock</h1>
        <br>

        <?php
        if(isset($_SESSION['stock'])){
            echo $_SESSION['stock'];
            unset($_SESSION['stock']);
        }
        ?>

        <br>

        <table class="tbl-full">
            <tr>
                <th>S.N.</th>
                <th>Food Item</th>
                <th>Image</th>
                <th>Category</th>
                <th>Current Stock</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php
            // Get all food items with their categories
            $sql = "SELECT f.*, c.title as category_name 
                    FROM tbl_food f 
                    LEFT JOIN tbl_category c ON f.category_id = c.id 
                    ORDER BY f.stock ASC, f.title ASC";
            
            $res = mysqli_query($conn, $sql);
            
            if($res && mysqli_num_rows($res) > 0){
                $sn = 1;
                while($row = mysqli_fetch_assoc($res)){
                    $id = $row['id'];
                    $title = $row['title'];
                    $image_name = $row['image_name'];
                    $category_name = $row['category_name'];
                    $stock = $row['stock'];
                    $active = $row['active'];
                    ?>
                    
                    <tr>
                        <td><?php echo $sn++; ?></td>
                        <td><?php echo $title; ?></td>
                        <td>
                            <?php if($image_name != ""): ?>
                                <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" width="80" height="60" style="border-radius: 5px;">
                            <?php else: ?>
                                <div style="width:80px; height:60px; background:#f0f0f0; border-radius:5px; display:flex; align-items:center; justify-content:center;">
                                    <span style="color:#999;">No Image</span>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $category_name ?: 'Uncategorized'; ?></td>
                        <td>
                            <span class="
                                <?php 
                                if($stock == 0) echo 'stock-out';
                                elseif($stock < 5) echo 'stock-low';
                                elseif($stock < 10) echo 'stock-medium';
                                else echo 'stock-high';
                                ?>
                            ">
                                <?php echo $stock; ?> pcs
                            </span>
                        </td>
                        <td><?php echo $active; ?></td>
                        <td>
                            <a href="update-stock.php?id=<?php echo $id; ?>" class="btn-secondary">Update Stock</a>
                            <a href="stock-history.php?id=<?php echo $id; ?>" class="btn-primary">View History</a>
                        </td>
                    </tr>

                    <?php
                }
            } else {
                echo "<tr><td colspan='7' class='error'>No food items found.</td></tr>";
            }
            ?>
        </table>
    </div>
</div>

<style>
.stock-out {
    color: #dc3545;
    font-weight: bold;
    background: #f8d7da;
    padding: 5px 10px;
    border-radius: 4px;
}

.stock-low {
    color: #ffc107;
    font-weight: bold;
    background: #fff3cd;
    padding: 5px 10px;
    border-radius: 4px;
}

.stock-medium {
    color: #fd7e14;
    font-weight: bold;
    background: #ffe5d0;
    padding: 5px 10px;
    border-radius: 4px;
}

.stock-high {
    color: #28a745;
    font-weight: bold;
    background: #d4edda;
    padding: 5px 10px;
    border-radius: 4px;
}
</style>

<?php include('partials/footer.php'); ?>