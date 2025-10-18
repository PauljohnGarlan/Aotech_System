<?php
include 'config.php';

$database = new Database();
$db = $database->getConnection();

echo "<h2>Updating Product Images</h2>";

// Update each product with correct image names
$updates = [
    ['id' => 1, 'image' => 'Plain_burg.png'],
    ['id' => 2, 'image' => 'Cheese_burg.png'],
    ['id' => 3, 'image' => 'cheese_fries.png'],
    ['id' => 4, 'image' => 'bbq_fries.png'],
    ['id' => 5, 'image' => 'Sour_Fries.png'],
    ['id' => 6, 'image' => 'Mango_Shake.png'],
    ['id' => 7, 'image' => 'Chocolate_Shake.png'],
    ['id' => 8, 'image' => 'Oreo_Shake.png']
];

foreach($updates as $update) {
    $sql = "UPDATE tbl_food SET image_name = :image WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':image', $update['image']);
    $stmt->bindParam(':id', $update['id']);
    
    if($stmt->execute()) {
        echo "✅ Updated ID {$update['id']} with image: {$update['image']}<br>";
    } else {
        echo "❌ Failed to update ID {$update['id']}<br>";
    }
}

echo "<h3>✅ All images updated!</h3>";

// Verify the updates
echo "<h3>Current Products with Images:</h3>";
$sql = "SELECT id, title, image_name FROM tbl_food ORDER BY id";
$stmt = $db->prepare($sql);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($products as $p) {
    echo "ID: {$p['id']} - {$p['title']} - Image: {$p['image_name']}<br>";
}
?>