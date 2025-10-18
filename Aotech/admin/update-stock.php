<?php
// update-stock.php
include('../config/constant.php');

// Check if food ID is provided
if(isset($_GET['id'])) {
    $food_id = $_GET['id'];
    
    // Get the food details from tbl_managefood
    $sql = "SELECT * FROM tbl_managefood WHERE id='$food_id'";
    $res = mysqli_query($conn, $sql);
    
    if($res && mysqli_num_rows($res) == 1) {
        $row = mysqli_fetch_assoc($res);
        
        $title = $row['title'];
        $description = $row['description'];
        $price = $row['price'];
        $quantity = $row['quantity'];
        $image_name = $row['image_name'];
        $category_id = $row['category_id'];
        
        // Check if this food already exists in tbl_food
        $check_sql = "SELECT * FROM tbl_food WHERE title='$title'";
        $check_res = mysqli_query($conn, $check_sql);
        
        if($check_res && mysqli_num_rows($check_res) > 0) {
            // Food exists in tbl_food - update the quantity
            $existing_food = mysqli_fetch_assoc($check_res);
            $existing_id = $existing_food['id'];
            $existing_quantity = $existing_food['quantity'];
            
            // Calculate new quantity
            $new_quantity = $existing_quantity + $quantity;
            
            // Update the food in tbl_food
            $update_sql = "UPDATE tbl_food SET 
                          quantity='$new_quantity',
                          price='$price',
                          description='$description',
                          image_name='$image_name',
                          category_id='$category_id',
                          active='Yes'
                          WHERE id='$existing_id'";
            
            $update_res = mysqli_query($conn, $update_sql);
            
            if($update_res) {
                // Success - update the quantity in tbl_managefood to 0 (since we've transferred all stock)
                $update_manage_sql = "UPDATE tbl_managefood SET quantity=0 WHERE id='$food_id'";
                mysqli_query($conn, $update_manage_sql);
                
                $_SESSION['stock'] = "<div class='success'>Stock successfully added to foods menu! Quantity updated.</div>";
            } else {
                $_SESSION['stock'] = "<div class='error'>Failed to update stock in foods menu.</div>";
            }
            
        } else {
            // Food doesn't exist in tbl_food - insert new record
            $insert_sql = "INSERT INTO tbl_food SET 
                          title='$title',
                          description='$description',
                          price='$price',
                          quantity='$quantity',
                          image_name='$image_name',
                          category_id='$category_id',
                          active='Yes'";
            
            $insert_res = mysqli_query($conn, $insert_sql);
            
            if($insert_res) {
                // Success - update the quantity in tbl_managefood to 0 (since we've transferred all stock)
                $update_manage_sql = "UPDATE tbl_managefood SET quantity=0 WHERE id='$food_id'";
                mysqli_query($conn, $update_manage_sql);
                
                $_SESSION['stock'] = "<div class='success'>Food successfully added to foods menu with stock!</div>";
            } else {
                $_SESSION['stock'] = "<div class='error'>Failed to add food to foods menu.</div>";
            }
        }
        
    } else {
        $_SESSION['stock'] = "<div class='error'>Food item not found.</div>";
    }
} else {
    $_SESSION['stock'] = "<div class='error'>No food item selected.</div>";
}

// Redirect back to manage-food.php
header('location: manage-food.php');
exit();
?>