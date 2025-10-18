<?php
// foods.php - show real-time stock status using mysqli
// Use the mysqli connection defined in config/constant.php (provides $conn and starts session)
include_once('config/constant.php');

// Fetch products with stock information from tbl_managefood
$products = [];
$db_error = '';
$sql = "SELECT id, title, description, price, quantity, image_name FROM tbl_managefood WHERE active='Yes' ORDER BY title";

if (isset($conn)) {
    $res = mysqli_query($conn, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        while($row = mysqli_fetch_assoc($res)) {
            $products[] = $row;
        }
    } else {
        if ($res === false) {
            $db_error = mysqli_error($conn);
        }
    }
} else {
    $db_error = 'Database connection ($conn) is not defined.';
}

// If no products found in DB we leave $products empty so the UI shows a friendly message
// This ensures only admin-managed items from tbl_managefood are displayed
// (no hard-coded fallback items)

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AOTECH online ord Website</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Clean Food Menu Section Only */
        .food-menu {
            padding: 60px 0;
            background: #f8f9fa;
        }
        
        .food-menu h2 {
            font-size: 2.2rem;
            margin-bottom: 40px;
            color: #2c3e50;
            font-weight: 600;
            text-align: center;
        }
        
        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .food-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .food-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .food-img {
            height: 180px;
            overflow: hidden;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .food-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .food-content {
            padding: 20px;
        }
        
        .food-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        
        .food-content h4 {
            font-size: 1.3rem;
            color: #2c3e50;
            font-weight: 600;
            margin: 0;
        }
        
        .food-price {
            font-size: 1.4rem;
            font-weight: 700;
            color: #e74c3c;
        }
        
        .food-price::before {
            content: '₱';
        }
        
        .food-detail {
            color: #666;
            line-height: 1.5;
            margin-bottom: 15px;
            font-size: 0.95rem;
            min-height: 60px;
        }
        
        .stock-status {
            margin-bottom: 15px;
            font-size: 0.9rem;
            padding: 8px 12px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }
        
        .stock-in {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .stock-low {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .stock-out {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .order-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            width: 100%;
            font-size: 1rem;
        }
        
        .order-btn:hover {
            background: #2980b9;
        }
        
        .order-btn:disabled {
            background: #95a5a6;
            cursor: not-allowed;
        }
        
        .order-btn:disabled:hover {
            background: #95a5a6;
        }

        /* Food Search Section */
        .food-search {
            background: #2c3e50;
            padding: 30px 0;
        }
        
        #search-form {
            display: flex;
            justify-content: center;
            gap: 10px;
            max-width: 500px;
            margin: 0 auto;
        }
        
        #search-input {
            flex: 1;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .btn-primary {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }

        /* Debug info */
        .debug-info {
            background: #f8f9fa;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            font-family: monospace;
            font-size: 12px;
        }

        /* Responsive Design for Food Menu Only */
        @media (max-width: 768px) {
            .food-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .food-menu h2 {
                font-size: 1.8rem;
            }
            
            #search-form {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar Section Starts Here - UNCHANGED -->
    <section class="navbar">
        <div class="container">
            <div class="logo">
                <a href="#" title="Logo">
                    <img src="images/logo.png" alt="Restaurant Logo" class="img-responsive">
                </a>
            </div>

            <div class="menu text-right">
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="categories.html">Categories</a></li>
                    <li><a href="foods.php">Menu</a></li>
                    <li><a href="code/index.php">Order</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>

            <div class="clearfix"></div>
        </div>
    </section>

    <!-- Food Search Section -->
    <section class="food-search text-center">
        <div class="container">
            <form id="search-form">
                <input type="search" id="search-input" name="search" placeholder="Search for Food.." required>
                <input type="submit" name="submit" value="Search" class="btn btn-primary">
            </form>
        </div>
    </section>

    <!-- Clean Food Menu Section -->
    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Food Menu</h2>
            
            <!-- Debug Information -->
            <?php if(isset($_GET['debug'])): ?>
            <div class="debug-info">
                <strong>Debug Info:</strong><br>
                Products Found: <?php echo count($products); ?><br>
                <?php foreach($products as $p): ?>
                - ID: <?php echo $p['id']; ?>, Title: <?php echo $p['title']; ?>, Quantity: <?php echo $p['quantity']; ?><br>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            
            <div class="food-grid">
                <?php if(!empty($products)): ?>
                    <?php foreach($products as $product): 
                        // Determine stock status
                        $stock_class = '';
                        $stock_text = '';
                        $is_out_of_stock = $product['quantity'] <= 0;
                        
                        if($is_out_of_stock) {
                            $stock_class = 'stock-out';
                            $stock_text = 'Out of Stock';
                        } elseif($product['quantity'] <= 5) {
                            $stock_class = 'stock-low';
                            $stock_text = 'Low Stock (' . $product['quantity'] . ' left)';
                        } else {
                            $stock_class = 'stock-in';
                            $stock_text = 'In Stock (' . $product['quantity'] . ')';
                        }
                    ?>
                    <div class="food-card">
                        <div class="food-img">
                            <?php if(!empty($product['image_name']) && file_exists(__DIR__ . '/images/food/' . $product['image_name'])): ?>
                                <img src="images/food/<?php echo htmlspecialchars($product['image_name']); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>">
                            <?php else: ?>
                                <img src="images/logo.png" alt="<?php echo htmlspecialchars($product['title']); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="food-content">
                            <div class="food-header">
                                <h4><?php echo $product['title']; ?></h4>
                                <p class="food-price"><?php echo $product['price']; ?></p>
                            </div>
                            <p class="food-detail">
                                <?php echo $product['description']; ?>
                            </p>
                            <div class="stock-status <?php echo $stock_class; ?>">
                                <?php echo $stock_text; ?>
                            </div>
                            <?php if($is_out_of_stock): ?>
                                <button class="order-btn" disabled>Out of Stock</button>
                            <?php else: ?>
                                <a href="code/index.php?product_id=<?php echo $product['id']; ?>&product_name=<?php echo urlencode($product['title']); ?>&price=<?php echo $product['price']; ?>" class="order-btn">Order Now</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                        <h3>No food items available at the moment.</h3>
                        <p>Please check back later.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="clearfix"></div>
            
            <!-- Add debug link -->
            <div style="text-align: center; margin-top: 20px;">
                <a href="?debug=1" style="color: #666; text-decoration: none;">Debug Info</a>
            </div>
        </div>
    </section>

    <!-- Social Section Starts Here - UNCHANGED -->
    <section class="social">
        <div class="container text-center">
            <ul>
                <li>
                    <a href="https://www.facebook.com/"><img src="https://img.icons8.com/fluent/50/000000/facebook-new.png"/></a>
                </li>
                <li>
                    <a href="https://www.instagram.com/"><img src="https://img.icons8.com/fluent/48/000000/instagram-new.png"/></a>
                </li>
                <a href="https://www.tiktok.com/@kikotejada2?_t=ZS-8zfeZKQHPDk&_r=1" target="_blank">
                    <img src="https://img.icons8.com/fluent/48/000000/tiktok.png"/>
                </a>
            </ul>
        </div>
    </section>

    <!-- Footer Section - UNCHANGED -->
    <section class="footer">
        <div class="container text-center">
            <p>All rights reserved. Designed By <a href="#">AOTECH</a></p>
        </div>
    </section>

    <script>
        function filterFoods() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const foodCards = document.querySelectorAll('.food-card');

            foodCards.forEach(card => {
                const foodName = card.querySelector('h4').textContent.toLowerCase();
                if (foodName.includes(searchTerm)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        document.getElementById('search-form').addEventListener('submit', function(event) {
            event.preventDefault();
            filterFoods();
        });

        document.getElementById('search-input').addEventListener('keyup', filterFoods);
    </script>
</body>
</html>