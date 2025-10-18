<?php
include 'config.php';

$database = new Database();
$db = $database->getConnection();
$paymentSystem = new PaymentSystem($db);

$stats = $paymentSystem->getDashboardStats();
$recent_orders = $paymentSystem->getRecentOrders(20);
$notifications = $paymentSystem->getOwnerNotifications(10);
$cash_receipts = $paymentSystem->getCashReceipts();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Owner Dashboard - Payment Alerts</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Add this CSS for cash receipts */
        .change-amount.has-change {
            color: #28a745;
            font-weight: bold;
            background: #d4edda;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .change-amount.no-change {
            color: #6c757d;
            background: #f8f9fa;
            padding: 4px 8px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="logo">
                <h2>👑 Owner Dashboard</h2>
                <p>GCash: 096494305533</p>
            </div>
            <nav>
                <a href="index.php" class="nav-link">🛒 New Order</a>
                <a href="owner-dashboard.php" class="nav-link active">📊 Owner View</a>
                <a href="dashboard.php" class="nav-link">👥 Customer View</a>
            </nav>
        </div>
        
        <div class="main-content">
            <div class="header">
                <h1>Owner Dashboard</h1>
                <p>Real-time payment notifications to YOUR GCash: <strong>096494305533</strong></p>
            </div>
            
            <!-- Notifications -->
            <div class="notifications-section">
                <h2>🔔 Recent Payment Notifications</h2>
                <div class="notifications-list">
                    <?php foreach($notifications as $notification): ?>
                    <div class="notification-card">
                        <div class="notification-time">
                            <?php echo date('M j, g:i A', strtotime($notification['created_at'])); ?>
                        </div>
                        <div class="notification-message">
                            <?php echo nl2br($notification['details']); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="table-section">
                <h2>Recent Orders & Payments</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Order No.</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Amount</th>
                                <th>Customer Number</th>
                                <th>Payment Method</th>
                                <th>Status</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_orders as $order): ?>
                            <tr>
                                <td><?php echo $order['order_number']; ?></td>
                                <td><?php echo $order['customer_name']; ?></td>
                                <td><?php echo $order['product_name']; ?></td>
                                <td>₱<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <?php if($order['customer_payment_number']): ?>
                                        <span class="customer-number"><?php echo $order['customer_payment_number']; ?></span>
                                    <?php else: ?>
                                        <em>Not provided</em>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="payment-method <?php echo strtolower($order['payment_method']); ?>">
                                        <?php echo strtoupper($order['payment_method']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status status-<?php echo strtolower($order['payment_status']); ?>">
                                        <?php echo strtoupper($order['payment_status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, g:i A', strtotime($order['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Cash Receipts Section -->
            <div class="table-section">
                <h2>💰 Recent Cash Receipts</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Order No.</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Total Amount</th>
                                <th>Amount Paid</th>
                                <th>Change</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($cash_receipts)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 20px;">
                                        No cash receipts found.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($cash_receipts as $receipt): ?>
                                <tr>
                                    <td><?php echo $receipt['order_number']; ?></td>
                                    <td><?php echo $receipt['customer_name']; ?></td>
                                    <td><?php echo $receipt['product_name']; ?></td>
                                    <td>₱<?php echo number_format($receipt['total_amount'], 2); ?></td>
                                    <td>₱<?php echo number_format($receipt['amount_paid'], 2); ?></td>
                                    <td>
                                        <span class="change-amount <?php echo $receipt['change_amount'] > 0 ? 'has-change' : 'no-change'; ?>">
                                            ₱<?php echo number_format($receipt['change_amount'], 2); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, g:i A', strtotime($receipt['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>