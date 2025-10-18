<?php
session_start();
include 'config.php';

if(!isset($_SESSION['payment_code'])) {
    header("Location: index.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$paymentSystem = new PaymentSystem($db);

$payment = $paymentSystem->getPayment($_SESSION['payment_code']);

if(!$payment) {
    die("Payment not found!");
}

$method = $_GET['method'] ?? 'cash';

// Store order details in session for the dashboard button
$_SESSION['order_id'] = $payment['order_id'];
$_SESSION['order_number'] = $payment['order_number'];
$_SESSION['total_amount'] = $payment['amount'];

// Update order status to paid
$paymentSystem->updateOrderStatus($payment['order_id'], 'paid');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Successful</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success-container {
            text-align: center;
            padding: 40px 20px;
            max-width: 600px;
            margin: 0 auto;
        }
        .success-icon {
            font-size: 5em;
            color: #28a745;
            margin-bottom: 20px;
        }
        .success-title {
            font-size: 2.5em;
            color: #28a745;
            margin-bottom: 20px;
        }
        .order-details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin: 25px 0;
            text-align: left;
        }
        .detail-item {
            display: flex;
            justify-content: space-between;
            margin: 12px 0;
            padding: 8px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .detail-item:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: bold;
            color: #495057;
        }
        .detail-value {
            font-weight: bold;
            color: #212529;
        }
        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 160px;
            text-align: center;
        }
        .btn-dashboard {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        .btn-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        .btn-primary {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
        }
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #545b62);
            color: white;
        }
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        }
        .cash-note {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            color: #155724;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-container">
            <div class="success-icon">✅</div>
            <h1 class="success-title">Payment Successful!</h1>
            
            <?php if($method === 'cash'): ?>
            <div class="cash-note">
                <h3>💰 Cash Payment Confirmed</h3>
                <p>Please prepare exact cash amount when picking up your order.</p>
            </div>
            <?php endif; ?>
            
            <div class="order-details">
                <div class="detail-item">
                    <span class="detail-label">Order Number:</span>
                    <span class="detail-value"><?php echo $payment['order_number']; ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Product:</span>
                    <span class="detail-value"><?php echo $payment['product_name']; ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Amount Paid:</span>
                    <span class="detail-value">₱<?php echo number_format($payment['amount'], 2); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Payment Method:</span>
                    <span class="detail-value" style="color: #28a745;"><?php echo strtoupper($payment['payment_method']); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Payment Status:</span>
                    <span class="detail-value" style="color: #28a745;">PAID</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Paid At:</span>
                    <span class="detail-value"><?php echo date('M j, Y g:i A'); ?></span>
                </div>
            </div>
            
            <!-- Dashboard Button Section -->
            <div class="button-group">
                <a href="index.php" class="btn btn-primary">
                    🛒 New Order
                </a>
                <a href="../index.html" class="btn btn-secondary">
                    🏠 Back to Home
                </a>
            </div>
            
            <p style="margin-top: 20px; color: #666; font-size: 0.9em;">
                You can track all orders and view sales statistics in the dashboard.
            </p>
        </div>
    </div>
</body>
</html>