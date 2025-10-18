<?php
include 'config.php';

$database = new Database();
$db = $database->getConnection();

echo "<h2>Creating tbl_food table...</h2>";

// SQL to create tbl_food table
$sql = "
CREATE TABLE IF NOT EXISTS tbl_food (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_name VARCHAR(255),
    category_id INT,
    featured VARCHAR(10),
    active VARCHAR(10),
    quantity INT DEFAULT 100,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
";

try {
    $stmt = $db->prepare($sql);
    $stmt->execute();
    echo "✅ tbl_food table created successfully!<br>";
    
    // Insert sample data
    $insert_sql = "
    INSERT INTO tbl_food (title, description, price, quantity, active) VALUES
    ('Plain Burger', 'A simple sandwich with a grilled beef patty inside a soft bun.', 20.00, 100, 'Yes'),
    ('Cheese Burger', 'A juicy beef patty topped with melted cheese, served in a soft bun.', 25.00, 100, 'Yes'),
    ('Cheese Fries', 'Crispy fries smothered in melted, gooey cheese for a rich and savory treat.', 30.00, 100, 'Yes'),
    ('BBQ Fries', 'Golden fries topped with flavorful barbecue sauce and seasoning.', 40.00, 100, 'Yes'),
    ('Sour Cream Fries', 'Crispy fries coated with a tangy, sour flavor that is both bold and refreshing.', 35.00, 100, 'Yes'),
    ('Mango Shake', 'A creamy, refreshing shake blended with sweet, ripe mangoes for a tropical delight.', 50.00, 100, 'Yes'),
    ('Chocolate Shake', 'Rich and creamy chocolate shake for a sweet, indulgent treat.', 40.00, 100, 'Yes'),
    ('Oreo Shake', 'Creamy shake with Oreo cookie pieces for a chocolaty treat.', 45.00, 100, 'Yes')
    ";
    
    $insert_stmt = $db->prepare($insert_sql);
    $insert_stmt->execute();
    echo "✅ Sample food data inserted!<br>";
    
    echo "<h3>✅ DONE! Stock system should now work.</h3>";
    
    echo "<p><a href='../foods.php'>Check Food Menu</a></p>";
    echo "<p><a href='index.php'>Test Order System</a></p>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}
?>