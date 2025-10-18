    <?php
    include 'config.php';

    $database = new Database();
    $db = $database->getConnection();
    $paymentSystem = new PaymentSystem($db);

    $selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

    $stats = $paymentSystem->getDashboardStats($selected_date);
    $all_orders = $paymentSystem->getAllOrders($selected_date);
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Dashboard - Payment System</title>
        <link rel="stylesheet" href="style.css">
        <style>
            .product-link {
                color: black;
                cursor: pointer;
                text-decoration: underline;
                font-weight: bold;
            }
            .product-link:hover {
                color: #ff0000ff;
            }
            .modal {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                z-index: 1000;
                align-items: center;
                justify-content: center;
            }
            .modal-content {
                background: white;
                padding: 30px;
                border-radius: 10px;
                max-width: 500px;
                width: 90%;
                max-height: 80vh;
                overflow-y: auto;
            }
            .modal-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
                border-bottom: 2px solid #0077B6;
                padding-bottom: 10px;
            }
            .modal-title {
                font-size: 1.5em;
                font-weight: bold;
                color: #000000ff;
            }
            .close-modal {
                background: none;
                border: none;
                font-size: 1.5em;
                cursor: pointer;
                color: #666;
            }
            .close-modal:hover {
                color: #000;
            }
            .order-items {
                margin: 15px 0;
            }
            .order-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px;
                border-bottom: 1px solid #eee;
            }
            .order-item:last-child {
                border-bottom: none;
            }
            .item-name {
                font-weight: bold;
            }
            .item-details {
                color: #666;
                font-size: 0.9em;
            }
            .item-total {
                font-weight: bold;
                color: #0077B6;
            }
            .table-container {
                max-height: 600px;
                overflow-y: auto;
                border: 1px solid #ddd;
                border-radius: 8px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            th {
                position: sticky;
                top: 0;
                background: #000000ff;
                color: white;
                z-index: 10;
            }
            .date-filter {
                margin: 20px 0;
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .date-filter label {
                font-weight: bold;
                color: #000000ff;
            }
            .date-filter input {
                padding: 8px 12px;
                border: 2px solid #0077B6;
                border-radius: 5px;
                font-size: 1em;
            }
            .date-filter button {
                padding: 8px 16px;
                background: #0077B6;
                color: white;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 1em;
            }
            .date-filter button:hover {
                background: #005a8f;
            }
            .current-date {
                font-size: 1.1em;
                font-weight: bold;
                color: #0077B6;
                margin-left: 10px;
            }
            .refresh-status {
                font-size: 0.9em;
                color: #28a745;
                margin-left: 10px;
            }
            
            /* New Collapsible Sidebar Styles */
            .dashboard {
                display: flex;
                min-height: 100vh;
            }
            .sidebar {
                width: 0;
                background: #000000ff;
                color: white;
                transition: width 0.3s ease;
                overflow: hidden;
                position: fixed;
                left: 0;
                top: 0;
                height: 100%;
                z-index: 1000;
            }
            .sidebar.open {
                width: 250px;
            }
            .logo {
                padding: 20px;
                border-bottom: 1px solid #333;
            }
            .logo h2 {
                margin: 0;
                color: white;
            }
            nav {
                padding: 20px 0;
            }
            .nav-link {
                display: block;
                padding: 12px 20px;
                color: white;
                text-decoration: none;
                transition: background 0.3s;
            }
            .nav-link:hover {
                background: #0077B6;
            }
            .nav-link.active {
                background: #0077B6;
            }
            .main-content {
                flex: 1;
                margin-left: 0;
                transition: margin-left 0.3s ease;
            }
            .main-content.sidebar-open {
                margin-left: 250px;
            }
            .menu-toggle {
                background: none;
                border: none;
                font-size: 1.5em;
                cursor: pointer;
                padding: 10px;
                color: #000000ff;
            }
            .header {
                display: flex;
                align-items: center;
                gap: 15px;
                padding: 20px;
                background: white;
                border-bottom: 1px solid #ddd;
            }
            
            /* Payment Method Badges */
            .payment-method {
                padding: 4px 8px;
                border-radius: 4px;
                font-weight: bold;
                font-size: 0.85em;
            }
            .payment-method.gcash {
                background: #e3f2fd;
                color: #0077B6;
                border: 1px solid #0077B6;
            }
            .payment-method.maya {
                background: #e8f4fd;
                color: #00A3FF;
                border: 1px solid #00A3FF;
            }
            .payment-method.cash {
                background: #e8f5e8;
                color: #28a745;
                border: 1px solid #28a745;
            }
            
            /* Status Badges */
            .status {
                padding: 4px 8px;
                border-radius: 4px;
                font-weight: bold;
                font-size: 0.85em;
            }
            .status-pending {
                background: #f  ff3cd;
                color: #856404;
                border: 1px solid #ffeaa7;
            }
            .status-paid {
                background: #d4edda;
                color: #155724;
                border: 1px solid #c3e6cb;
            }
            .status-failed {
                background: #f8d7da;
                color: #721c24;
                border: 1px solid #f5c6cb;
            }
        </style>
    </head>
    <body>
        <div class="dashboard">
            <!-- Collapsible Sidebar -->
            <div class="sidebar" id="sidebar">
                <div class="logo">
                    <h2>📊 Dashboard</h2>
                </div>
                <nav>
                    <a href="index.php" class="nav-link">🛒 New Order</a>
                    <a href="dashboard.php" class="nav-link active">📊 Dashboard</a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="main-content" id="mainContent">
                <div class="header">
                    <button class="menu-toggle" onclick="toggleSidebar()">☰ Dashboard</button>
                    <h1 style="margin: 0;">Payment System Dashboard</h1>
                </div>
                
                <!-- Date Filter -->
                <div class="date-filter">
                    <label for="datePicker">Filter by Date:</label>
                    <input type="date" id="datePicker" name="date" value="<?php echo $selected_date; ?>">
                    <button onclick="filterByDate()">Apply Filter</button>
                    <span class="current-date">
                        Showing orders for: <?php echo date('M j, Y', strtotime($selected_date)); ?>
                        <?php echo ($selected_date == date('Y-m-d')) ? ' (Today)' : ''; ?>
                    </span>
                </div>
                
                <!-- Statistics Cards -->
                <div id="statsSection" class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">📦</div>
                        <div class="stat-info">
                            <h3><?php echo $stats['total_orders']; ?></h3>
                            <p>Total Orders</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">💰</div>
                        <div class="stat-info">
                            <h3>₱<?php echo number_format($stats['total_revenue'], 2); ?></h3>
                            <p>Total Sell</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">⏳</div>
                        <div class="stat-info">
                            <h3><?php echo $stats['pending_payments']; ?></h3>
                            <p>Pending Payments</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">✅</div>
                        <div class="stat-info">
                            <h3><?php echo $stats['completed_orders']; ?></h3>
                            <p>Completed Orders</p>
                        </div>
                    </div>
                </div>
                
                <!-- All Orders Table -->
                <div id="ordersSection" class="table-section">
                    <h2>All Orders (<?php echo count($all_orders); ?> total)</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Order No.</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                    <th>Status</th>
                                    <th>Date & Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($all_orders)): ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 20px;">
                                            No orders found for <?php echo date('M j, Y', strtotime($selected_date)); ?>.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($all_orders as $order): 
                                        // Decode products_json to get actual items
                                        $products = [];
                                        $has_multiple_items = false;
                                        
                                        if(!empty($order['products_json'])) {
                                            $products = json_decode($order['products_json'], true);
                                            $has_multiple_items = is_array($products) && count($products) > 1;
                                        }
                                        
                                        // Determine payment method class
                                        $payment_method_class = strtolower($order['payment_method'] ?? 'pending');
                                        $payment_method_display = strtoupper($order['payment_method'] ?? 'PENDING');
                                        
                                        // Determine status class
                                        $status_class = strtolower($order['payment_status'] ?? 'pending');
                                        $status_display = strtoupper($order['payment_status'] ?? 'PENDING');
                                    ?>
                                    <tr>
                                        <td><?php echo $order['order_number']; ?></td>
                                        <td><?php echo $order['customer_name']; ?></td>
                                        <td>
                                            <?php if($has_multiple_items): ?>
                                                <span class="product-link" onclick="showOrderDetails('<?php echo $order['order_number']; ?>', <?php echo htmlspecialchars(json_encode($products), ENT_QUOTES, 'UTF-8'); ?>, <?php echo $order['total_amount']; ?>)">
                                                    <?php echo $order['product_name']; ?>
                                                </span>
                                            <?php else: ?>
                                                <?php echo $order['product_name']; ?>
                                            <?php endif; ?>
                                        </td>
                                        <td>₱<?php echo number_format($order['total_amount'], 2); ?></td>
                                        <td>
                                            <span class="payment-method <?php echo $payment_method_class; ?>">
                                                <?php echo $payment_method_display; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="status status-<?php echo $status_class; ?>">
                                                <?php echo $status_display; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Details Modal -->
        <div id="orderModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title" id="modalTitle">Order Details</div>
                    <button class="close-modal" onclick="closeModal()">&times;</button>
                </div>
                <div id="modalContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>

        <script>
        let refreshInterval = null;
        let sidebarOpen = false;
        
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebarOpen = !sidebarOpen;
            
            if (sidebarOpen) {
                sidebar.classList.add('open');
                mainContent.classList.add('sidebar-open');
            } else {
                sidebar.classList.remove('open');
                mainContent.classList.remove('sidebar-open');
            }
        }
        
        function showOrderDetails(orderNumber, products, totalAmount) {
            const modal = document.getElementById('orderModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalContent = document.getElementById('modalContent');
            
            // Build modal content
            let content = `
                <div class="order-info">
                    <p><strong>Order Number:</strong> ${orderNumber}</p>
                    <p><strong>Total Amount:</strong> ₱${parseFloat(totalAmount).toFixed(2)}</p>
                </div>
                <div class="order-items">
                    <h4>Order Items:</h4>
            `;
            
            if(Array.isArray(products)) {
                products.forEach(item => {
                    const itemTotal = item.price * item.quantity;
                    content += `
                        <div class="order-item">
                            <div>
                                <div class="item-name">${item.name}</div>
                                <div class="item-details">₱${item.price} × ${item.quantity}</div>
                            </div>
                            <div class="item-total">₱${itemTotal.toFixed(2)}</div>
                        </div>
                    `;
                });
            } else {
                // Fallback for single product orders
                content += `
                    <div class="order-item">
                        <div>
                            <div class="item-name">${products.name || 'Product'}</div>
                            <div class="item-details">₱${products.price || '0'} × ${products.quantity || '1'}</div>
                        </div>
                        <div class="item-total">₱${totalAmount.toFixed(2)}</div>
                    </div>
                `;
            }
            
            content += `</div>`;
            
            modalTitle.textContent = `Order: ${orderNumber}`;
            modalContent.innerHTML = content;
            modal.style.display = 'flex';
        }
        
        function closeModal() {
            document.getElementById('orderModal').style.display = 'none';
        }
        
        function filterByDate() {
            const datePicker = document.getElementById('datePicker');
            const selectedDate = datePicker.value;
            if (selectedDate) {
                window.location.href = `dashboard.php?date=${selectedDate}`;
            }
        }
        
        function refreshDashboard() {
            const datePicker = document.getElementById('datePicker');
            const selectedDate = datePicker.value;
            
            fetch(`dashboard-ajax.php?date=${selectedDate}`)  // Fixed: changed to dashboard-ajax.php
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Update stats section
                    document.getElementById('statsSection').innerHTML = data.stats;
                    
                    // Update orders section
                    document.getElementById('ordersSection').innerHTML = data.orders;
                    
                    // Update refresh timestamp
                    const now = new Date();
                    // Add refresh status element if it doesn't exist
                    let refreshStatus = document.getElementById('refreshStatus');
                    if (!refreshStatus) {
                        refreshStatus = document.createElement('span');
                        refreshStatus.id = 'refreshStatus';
                        refreshStatus.className = 'refresh-status';
                        document.querySelector('.date-filter').appendChild(refreshStatus);
                    }
                    
                })
                .catch(error => {
                    console.error('Refresh error:', error);
                });
        }
        
        // Start auto-refresh immediately
        refreshInterval = setInterval(() => {
            refreshDashboard();
        }, 30000); // 30 seconds
        
        // Also refresh immediately on page load
        setTimeout(refreshDashboard, 1000);
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.querySelector('.menu-toggle');
            
            if (sidebarOpen && !sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                toggleSidebar();
            }
        });
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('orderModal');
            if (event.target === modal) {
                closeModal();
            }
        }
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
        
        // Enter key to apply date filter
        document.getElementById('datePicker').addEventListener('keypress', function(event) {
            if (event.key === 'Enter') {
                filterByDate();
            }
        });
    </script>
    </body>
    </html>