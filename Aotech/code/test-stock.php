<?php
session_start();
include 'config.php';

$database = new Database();
$db = $database->getConnection();

echo "<h3>Stock Update Test</h3>";

// Test 1: Check current stock
$test_sql = "SELECT id, title, quantity FROM tbl_food WHERE id = 1";
$test_stmt = $db->prepare($test_sql);
$test_stmt->execute();
$product = $test_stmt->fetch(PDO::FETCH_ASSOC);

echo "Current Plain Burger Stock: " . $product['quantity'] . "<br>";

// Test 2: Try to reduce stock
$new_stock = $product['quantity'] - 1;
$update_sql = "UPDATE tbl_food SET quantity = :new_stock WHERE id = 1";
$update_stmt = $db->prepare($update_sql);
$update_stmt->bindParam(':new_stock', $new_stock, PDO::PARAM_INT);

if($update_stmt->execute()) {
    echo "✅ Stock updated successfully! New stock: $new_stock<br>";
} else {
    echo "❌ Stock update failed!<br>";
}

// Test 3: Verify update
$test_stmt->execute();
$updated_product = $test_stmt->fetch(PDO::FETCH_ASSOC);
echo "Verified Stock: " . $updated_product['quantity'] . "<br>";

echo "<hr><h4>All Products Stock:</h4>";
$all_sql = "SELECT id, title, quantity FROM tbl_food ORDER BY id";
$all_stmt = $db->prepare($all_sql);
$all_stmt->execute();
$products = $all_stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($products as $p) {
    echo "{$p['title']}: {$p['quantity']}<br>";
}
?>