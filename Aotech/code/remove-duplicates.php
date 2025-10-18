<?php
include 'config.php';

$database = new Database();
$db = $database->getConnection();

echo "<h2>Removing Duplicate Products</h2>";

// Keep the product with the lowest ID (the original)
$sql = "
DELETE FROM tbl_food 
WHERE id NOT IN (
    SELECT MIN(id) 
    FROM tbl_food 
    GROUP BY title
)
";

try {
    $stmt = $db->prepare($sql);
    $stmt->execute();
    
    echo "✅ Duplicates removed successfully!<br>";
    echo "Rows affected: " . $stmt->rowCount() . "<br>";
    
    // Check remaining products
    echo "<h3>Remaining Products:</h3>";
    $check_sql = "SELECT id, title, quantity FROM tbl_food ORDER BY id";
    $check_stmt = $db->prepare($check_sql);
    $check_stmt->execute();
    $products = $check_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($products as $p) {
        echo "ID: {$p['id']} - {$p['title']} - Stock: {$p['quantity']}<br>";
    }
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}
?>