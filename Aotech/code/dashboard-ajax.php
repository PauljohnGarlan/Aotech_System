<?php
include 'config.php';

$database = new Database();
$db = $database->getConnection();
$paymentSystem = new PaymentSystem($db);

// Get selected date from GET parameter, default to today
$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Get stats and orders for selected date
$stats = $paymentSystem->getDashboardStats($selected_date);
$all_orders = $paymentSystem->getAllOrders($selected_date);

// Generate stats HTML
$stats_html = '
<div class="stat-card">
    <div class="stat-icon">📦</div>
    <div class="stat-info">
        <h3>'.$stats['total_orders'].'</h3>
        <p>Total Orders</p>
    </div>
</div>

<div class="stat-card">
    <div class="stat-icon">💰</div>
    <div class="stat-info">
        <h3>₱'.number_format($stats['total_revenue'], 2).'</h3>
        <p>Total Sell</p>
    </div>
</div>

<div class="stat-card">
    <div class="stat-icon">⏳</div>
    <div class="stat-info">
        <h3>'.$stats['pending_payments'].'</h3>
        <p>Pending Payments</p>
    </div>
</div>

<div class="stat-card">
    <div class="stat-icon">✅</div>
    <div class="stat-info">
        <h3>'.$stats['completed_orders'].'</h3>
        <p>Completed Orders</p>
    </div>
</div>';

// Generate orders HTML
$orders_html = '<h2>All Orders ('.count($all_orders).' total)</h2>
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
        <tbody>';

if(empty($all_orders)) {
    $orders_html .= '
    <tr>
        <td colspan="7" style="text-align: center; padding: 20px;">
            No orders found for '.date('M j, Y', strtotime($selected_date)).'.
        </td>
    </tr>';
} else {
    foreach($all_orders as $order) {
        // Decode products_json to get actual items
        $products = [];
        $has_multiple_items = false;
        
        if(!empty($order['products_json'])) {
            $products = json_decode($order['products_json'], true);
            $has_multiple_items = is_array($products) && count($products) > 1;
        }
        
        $product_display = $order['product_name'];
        if($has_multiple_items) {
            $products_js = htmlspecialchars(json_encode($products), ENT_QUOTES, 'UTF-8');
            $product_display = '<span class="product-link" onclick="showOrderDetails(\''.$order['order_number'].'\', '.$products_js.', '.$order['total_amount'].')">'.$order['product_name'].'</span>';
        }
        
        $orders_html .= '
        <tr>
            <td>'.$order['order_number'].'</td>
            <td>'.$order['customer_name'].'</td>
            <td>'.$product_display.'</td>
            <td>₱'.number_format($order['total_amount'], 2).'</td>
            <td>
                <span class="payment-method '.strtolower($order['payment_method'] ?? 'pending').'">
                    '.strtoupper($order['payment_method'] ?? 'PENDING').'
                </span>
            </td>
            <td>
                <span class="status status-'.strtolower($order['payment_status'] ?? 'pending').'">
                    '.strtoupper($order['payment_status'] ?? 'PENDING').'
                </span>
            </td>
            <td>'.date('M j, Y g:i A', strtotime($order['created_at'])).'</td>
        </tr>';
    }
}

$orders_html .= '</tbody></table></div>';

// Return JSON response
header('Content-Type: application/json');
echo json_encode([
    'stats' => $stats_html,
    'orders' => $orders_html
]);
?>