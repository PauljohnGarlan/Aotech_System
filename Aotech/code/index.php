<?php
session_start();
include 'config.php';

$database = new Database();
$db = $database->getConnection();
$paymentSystem = new PaymentSystem($db);

$message = '';

// Fetch products from database with stock information
$products = [];
try {
    $sql = "SELECT id, title as name, price, quantity FROM tbl_food WHERE active='Yes' ORDER BY title";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    // Fallback to default products if database fails
    $products = [
        ['id' => 1, 'name' => 'Burger', 'price' => 20, 'quantity' => 100],
        ['id' => 2, 'name' => 'Shake', 'price' => 50, 'quantity' => 100],
        ['id' => 3, 'name' => 'Mango Shake', 'price' => 50, 'quantity' => 100],
        ['id' => 4, 'name' => 'Fries', 'price' => 30, 'quantity' => 100],
        ['id' => 5, 'name' => 'Burger w/Cheese', 'price' => 25, 'quantity' => 100],
        ['id' => 6, 'name' => 'Oreo Shake', 'price' => 50, 'quantity' => 100],
        ['id' => 7, 'name' => 'Cheese Fries', 'price' => 30, 'quantity' => 100],
        ['id' => 8, 'name' => 'Sour Cream Fries', 'price' => 30, 'quantity' => 100],
        ['id' => 9, 'name' => 'Bbq Fries', 'price' => 30, 'quantity' => 100]
    ];
}

// Check if product is passed via URL for auto-add
$autoAddProduct = null;
if(isset($_GET['product_id']) && isset($_GET['product_name']) && isset($_GET['price'])) {
    $autoAddProduct = [
        'id' => intval($_GET['product_id']),
        'name' => $_GET['product_name'],
        'price' => floatval($_GET['price']),
        'quantity' => 1
    ];
}

// FORM SUBMISSION PROCESSING
if(isset($_POST['submit_order'])) {
    try {
        // Process order with multiple products
        $orderData = [
            'customer_name' => $_POST['customer_name'],
            'customer_email' => $_POST['customer_email'],
            'customer_phone' => $_POST['customer_phone'],
            'products' => json_decode($_POST['cart_items'], true),
            'total_amount' => $_POST['total_amount']
        ];
        
        $order = $paymentSystem->createOrder($orderData);
        
        if($order) {
            
            
            $cart_items = json_decode($_POST['cart_items'], true);
            foreach($cart_items as $item) {
                $product_id = $item['id'];
                $quantity_ordered = $item['quantity'];
                
                try {
                    // Get current stock using PDO
                    $stock_sql = "SELECT quantity, title FROM tbl_food WHERE id = :product_id";
                    $stock_stmt = $db->prepare($stock_sql);
                    $stock_stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
                    $stock_stmt->execute();
                    
                    if($stock_stmt->rowCount() > 0) {
                        $stock_row = $stock_stmt->fetch(PDO::FETCH_ASSOC);
                        $current_stock = $stock_row['quantity'];
                        $product_name = $stock_row['title'];
                        
                        // Calculate new stock
                        $new_stock = $current_stock - $quantity_ordered;
                        if($new_stock < 0) $new_stock = 0;
                        
                        // Update stock in database using PDO
                        $update_sql = "UPDATE tbl_food SET quantity = :new_stock WHERE id = :product_id";
                        $update_stmt = $db->prepare($update_sql);
                        $update_stmt->bindParam(':new_stock', $new_stock, PDO::PARAM_INT);
                        $update_stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
                        $update_stmt->execute();
                        
                        // Check if stock is low and trigger warning
                        if($new_stock <= 5 && $new_stock > 0) {
                            $_SESSION['stock_warning'] = "<div class='warning'>⚠️ Low stock alert: $product_name has only $new_stock left!</div>";
                        } elseif($new_stock == 0) {
                            $_SESSION['stock_warning'] = "<div class='error'>❌ Out of stock: $product_name is now out of stock!</div>";
                        }
                    }
                } catch(PDOException $e) {
                    // Log error but don't stop the order process
                    error_log("Stock update error: " . $e->getMessage());
                }
             }
            
            
            // Redirect to payment method selection
            $_SESSION['order_id'] = $order['order_id'];
            $_SESSION['order_number'] = $order['order_number'];
            $_SESSION['total_amount'] = $order['total_amount'];
            header("Location: payment.php");
            exit;
        }
    } catch(Exception $e) {
        $message = "<div class='alert error'>Error: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AOTECH Order System</title>
    
    <!-- Link our CSS file -->
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Order System Specific Styles - LARGER SIZES */
        .order-container {
            width: 90%;
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }

        .order-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 30px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            color: white;
        }

        .order-header h1 {
            font-size: 3.5rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .order-header p {
            font-size: 1.3rem;
            opacity: 0.9;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .product-card {
            background: white;
            border-radius: 5px;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border: 2px solid transparent;
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-color: #0c0c0cff;
        }
        
        .product-card.selected {
            border-color: #000000ff;
            background: linear-gradient(135deg, #fff5f5 0%, #ffe3e3 100%);
        }
        
        .product-card.out-of-stock {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .product-card.out-of-stock:hover {
            transform: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-color: transparent;
        }
        
        .stock-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 0.7em;
            font-weight: bold;
        }
        
        .stock-in {
            background: #d4edda;
            color: #155724;
        }
        
        .stock-low {
            background: #fff3cd;
            color: #856404;
        }
        
        .stock-out {
            background: #f8d7da;
            color: #721c24;
        }
        
        .product-image {
            width: 100px;
            height: 100px;
            background: #f8f9fa;
            border-radius: 50%;
            margin: 0 auto 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
            transition: all 0.3s ease;
            border: 2px solid #e9ecef;
        }
        
        .product-card:hover .product-image {
            transform: scale(1.05);
            border-color: #ffffffff;
            background: #000000ff;
            color: white;
        }
        
        .product-card.out-of-stock:hover .product-image {
            transform: scale(1);
            border-color: #e9ecef;
            background: #f8f9fa;
            color: inherit;
        }
        
        .product-name {
            font-weight: bold;
            margin-bottom: 6px;
            color: #2f3542;
            font-size: 0.85em;
        }
        
        .product-price {
            color: #ff6b81;
            font-weight: bold;
            font-size: 0.9em;
        }
        
        .cart-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            border: 1px solid #e9ecef;
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
            background: white;
            margin-bottom: 8px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .cart-item:hover {
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        
        .cart-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .quantity-btn {
            width: 28px;
            height: 28px;
            border: 1px solid #ff6b81;
            background: white;
            color: #ff6b81;
            border-radius: 50%;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            font-size: 0.8em;
        }
        
        .quantity-btn:hover {
            background: #ff6b81;
            color: white;
            transform: scale(1.05);
        }
        
        .quantity-btn.remove {
            border-color: #dc3545;
            color: #dc3545;
        }
        
        .quantity-btn.remove:hover {
            background: #dc3545;
            color: white;
        }
        
        .quantity-btn:disabled {
            border-color: #6c757d;
            color: #6c757d;
            cursor: not-allowed;
        }
        
        .quantity-btn:disabled:hover {
            background: white;
            color: #6c757d;
            transform: none;
        }
        
        .quantity-display {
            font-weight: bold;
            min-width: 25px;
            text-align: center;
            font-size: 0.9em;
            color: #2f3542;
        }
        
        .cart-total {
            text-align: right;
            font-size: 1.1em;
            font-weight: bold;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #ff6b81;
            color: #2f3542;
        }
        
        .empty-cart {
            text-align: center;
            color: #6c757d;
            padding: 30px 15px;
            font-size: 0.9em;
        }
        
        .form-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: 1px solid #e9ecef;
        }
        
        .form-section h3 {
            color: #2f3542;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #ff6b81;
            font-size: 1.8rem;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #2f3542;
            font-size: 1.2rem;
        }
        
        .form-group input {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1.1rem;
            transition: all 0.3s;
        }
        
        .form-group input:focus {
            border-color: #ff6b81;
            outline: none;
            box-shadow: 0 0 5px rgba(255, 107, 129, 0.3);
            transform: translateY(-1px);
        }
        
        .btn-order {
            background: linear-gradient(135deg, #ff6b81 0%, #ff4757 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 1em;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-order:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 129, 0.3);
        }
        
        .btn-order:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-weight: bold;
            font-size: 0.9em;
        }
        
        .alert.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-weight: bold;
        }
        
        .footer-links {
            text-align: center;
            margin-top: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .footer-links a {
            color: #ff6b81;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.9em;
            padding: 6px 12px;
            border: 1px solid #ff6b81;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .footer-links a:hover {
            background: #ff6b81;
            color: white;
            text-decoration: none;
        }

        /* Mobile Responsive */
        @media only screen and (max-width: 768px){
            .order-container {
                width: 95%;
                padding: 8px;
            }
            
            .order-header h1 {
                font-size: 1.5rem;
            }
            
            .product-grid {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 8px;
            }
            
            .product-card {
                padding: 8px;
            }
            
            .product-image {
                width: 50px;
                height: 50px;
                font-size: 1.2em;
            }
            
            .cart-item {
                flex-direction: column;
                text-align: center;
                gap: 8px;
                padding: 8px;
            }
            
            .quantity-controls {
                justify-content: center;
            }
            
            .form-section {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar Section Starts Here - EXACT SAME AS INDEX.HTML -->
    <section class="navbar">
        <div class="container">
            <div class="logo">
                <a href="#" title="Logo">
                    <img src="../images/logo.png" alt="AOTECH Logo" class="img-responsive">
                </a>
            </div>

            <div class="menu text-right">
                <ul>
                    <li><a href="../index.html">Home</a></li>
                    <li><a href="../categories.html">Categories</a></li>
                    <li><a href="../foods.php">Menu</a></li>
                    <li><a href="index.php">Order</a></li>
                    <li><a href="../login.html">Logout</a></li>
                </ul>
            </div>

            <div class="clearfix"></div>
        </div>
    </section>

    <!-- Order System Content -->
    <div class="order-container">
        <div class="order-header">
            <h1>🛒 Order System</h1>
            <p>Place your order and pay via GCash or Maya</p>
        </div>
        
        <?php 
        echo $message; 
        if(isset($_SESSION['stock_warning'])) {
            echo $_SESSION['stock_warning'];
            unset($_SESSION['stock_warning']);
        }
        ?>
        
        <form method="POST" class="order-form">
            <div class="form-section">
                <h3>👤 Customer Information</h3>
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="customer_name" required placeholder="Enter your full name">
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="customer_email" required placeholder="Enter your email address">
                </div>
                
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="customer_phone" required placeholder="Enter your phone number">
                </div>
            </div>

            <div class="form-section">
                <h3>🍔 Select Products</h3>
                <div class="product-grid">
                    <?php foreach($products as $product): 
                        $stock_class = '';
                        $stock_text = '';
                        $is_out_of_stock = $product['quantity'] <= 0;
                        
                        if($is_out_of_stock) {
                            $stock_class = 'stock-out';
                            $stock_text = 'Out of Stock';
                        } elseif($product['quantity'] <= 5) {
                            $stock_class = 'stock-low';
                            $stock_text = 'Low Stock';
                        } else {
                            $stock_class = 'stock-in';
                            $stock_text = 'In Stock';
                        }
                    ?>
                    <div class="product-card <?php echo $is_out_of_stock ? 'out-of-stock' : ''; ?>" 
                         <?php if(!$is_out_of_stock): ?>onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo $product['name']; ?>', <?php echo $product['price']; ?>, <?php echo $product['quantity']; ?>)"<?php endif; ?>>
                        <div class="stock-badge <?php echo $stock_class; ?>">
                            <?php echo $stock_text; ?>
                        </div>
                        <div class="product-image">
                            <?php 
                            $icons = ['🍔', '🥤', '🥭🥤', '🍟', '🍔🧀', '🥤🍪', '🍟🧀', '🍟🧴', '🍟🥫'];
                            echo $icons[$product['id'] - 1] ?? '📦';
                            ?>
                        </div>
                        <div class="product-name"><?php echo $product['name']; ?></div>
                        <div class="product-price">₱<?php echo $product['price']; ?></div>
                        <?php if($is_out_of_stock): ?>
                            <div style="color: #dc3545; font-size: 0.8em; margin-top: 5px;">Sold Out</div>
                        <?php else: ?>
                            <div style="color: #666; font-size: 0.7em; margin-top: 5px;">Stock: <?php echo $product['quantity']; ?></div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-section">
                <h3>🛒 Your Order</h3>
                <div class="cart-section">
                    <div id="cartItems" class="empty-cart">
                        No items added yet. Click on products above to add to cart.
                    </div>
                    <div id="cartTotal" class="cart-total" style="display: none;">
                        Total: ₱<span id="totalAmount">0.00</span>
                    </div>
                </div>
                <input type="hidden" name="cart_items" id="cartItemsInput" required>
                <input type="hidden" name="total_amount" id="totalAmountInput" required>
            </div>
            
            <button type="submit" name="submit_order" class="btn-order" id="submitBtn" disabled>Continue to Payment</button>
        </form>
    </div>

    <script>
        let cart = [];
        
        // Auto-add product from URL parameters if available
        <?php if($autoAddProduct): ?>
        window.addEventListener('DOMContentLoaded', function() {
            const autoProduct = {
                id: <?php echo $autoAddProduct['id']; ?>,
                name: '<?php echo $autoAddProduct['name']; ?>',
                price: <?php echo $autoAddProduct['price']; ?>,
                quantity: 1
            };
            
            // Check if product is in stock
            const productElement = document.querySelector(`[onclick*="addToCart(<?php echo $autoAddProduct['id']; ?>"]`);
            if(productElement && !productElement.classList.contains('out-of-stock')) {
                // Check if product already exists in cart
                const existingItem = cart.find(item => item.id === autoProduct.id);
                
                if(existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cart.push(autoProduct);
                }
                
                updateCartDisplay();
                
                // Show success message
                const cartContainer = document.getElementById('cartItems');
                const successMsg = document.createElement('div');
                successMsg.className = 'alert success';
                successMsg.style.backgroundColor = '#d4edda';
                successMsg.style.color = '#155724';
                successMsg.style.border = '1px solid #c3e6cb';
                successMsg.style.padding = '10px';
                successMsg.style.borderRadius = '5px';
                successMsg.style.marginBottom = '15px';
                successMsg.innerHTML = `✅ <strong>${autoProduct.name}</strong> has been added to your cart!`;
                
                cartContainer.parentNode.insertBefore(successMsg, cartContainer);
            }
        });
        <?php endif; ?>
        
        function addToCart(productId, productName, price, stock) {
            // Check if product already in cart
            const existingItem = cart.find(item => item.id === productId);
            
            if(existingItem) {
                // Check if we can add more (not exceeding stock)
                if(existingItem.quantity < stock) {
                    existingItem.quantity += 1;
                } else {
                    alert(`Cannot add more ${productName}. Only ${stock} available in stock.`);
                    return;
                }
            } else {
                cart.push({
                    id: productId,
                    name: productName,
                    price: price,
                    quantity: 1,
                    stock: stock
                });
            }
            
            updateCartDisplay();
        }
        
        function updateQuantity(productId, change) {
            const item = cart.find(item => item.id === productId);
            
            if(item) {
                const newQuantity = item.quantity + change;
                
                // Check if new quantity is valid
                if(newQuantity <= 0) {
                    removeFromCart(productId);
                    return;
                }
                
                // Check if not exceeding stock
                if(newQuantity > item.stock) {
                    alert(`Cannot add more ${item.name}. Only ${item.stock} available in stock.`);
                    return;
                }
                
                item.quantity = newQuantity;
            }
            
            updateCartDisplay();
        }
        
        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            updateCartDisplay();
        }
        
        function updateCartDisplay() {
            const cartContainer = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');
            const totalAmount = document.getElementById('totalAmount');
            const cartItemsInput = document.getElementById('cartItemsInput');
            const totalAmountInput = document.getElementById('totalAmountInput');
            const submitBtn = document.getElementById('submitBtn');
            
            if(cart.length === 0) {
                cartContainer.innerHTML = '<div class="empty-cart">No items added yet. Click on products above to add to cart.</div>';
                cartTotal.style.display = 'none';
                submitBtn.disabled = true;
                return;
            }
            
            let html = '';
            let total = 0;
            
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                
                html += `
                    <div class="cart-item">
                        <div class="item-info">
                            <strong style="font-size: 0.9em;">${item.name}</strong><br>
                            <small style="font-size: 0.8em;">₱${item.price} × ${item.quantity} = ₱${itemTotal}</small>
                            ${item.quantity >= item.stock ? '<br><small style="color: orange; font-size: 0.7em;">⚠️ Max stock reached</small>' : ''}
                        </div>
                        <div class="quantity-controls">
                            <button type="button" class="quantity-btn remove" onclick="removeFromCart(${item.id})">×</button>
                            <button type="button" class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                            <span class="quantity-display">${item.quantity}</span>
                            <button type="button" class="quantity-btn" onclick="updateQuantity(${item.id}, 1)" ${item.quantity >= item.stock ? 'disabled' : ''}>+</button>
                        </div>
                    </div>
                `;
            });
            
            cartContainer.innerHTML = html;
            totalAmount.textContent = total.toFixed(2);
            cartTotal.style.display = 'block';
            
            // Update hidden inputs
            cartItemsInput.value = JSON.stringify(cart);
            totalAmountInput.value = total;
            
            // Enable submit button
            submitBtn.disabled = false;
        }
        
        // Add some sample animation
        document.querySelectorAll('.product-card:not(.out-of-stock)').forEach(card => {
            card.addEventListener('click', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
            });
        });
    </script>
</body>
</html>