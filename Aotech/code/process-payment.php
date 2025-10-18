<?php
session_start();
include 'config.php';

// INCLUDE ANG EMAIL FUNCTION
require 'send_receipt.php'; // DAPAT NASA CODE FOLDER DIN ITO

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

$message = '';

// GCash details    
$gcash_qr_image = 'qrcodes/qr.jpg';
$gcash_details = [
    'name' => "LO*D FR****S T. ",
    'mobile' => "+63 964 943 0553", 
    'user_id' => ".......7MYE5U", 
    'note' => "Transfer fees may apply."
];

// Maya details
$maya_qr_image = 'qrcodes/maya.jpg';
$maya_details = [
    'name' => "JESSIAH REPUYA",
    'username' => "@jessiah",
    'mobile' => "+63  0994 316 7881",
    'note' => "Transfer fees may apply"
];  

// Simulate payment confirmation - WITH EMAIL RECEIPT
$show_success_notification = false;
$email_message = '';
if(isset($_POST['confirm_payment'])) {
    $reference = strtoupper($payment['payment_method']) . rand(100000, 999999);
    if($paymentSystem->updatePaymentStatus($_SESSION['payment_code'], 'paid', $reference)) {
        $show_success_notification = true;
        $payment = $paymentSystem->getPayment($_SESSION['payment_code']);
        
        // Store order details in session for the dashboard button
        $_SESSION['order_id'] = $payment['order_id'];
        $_SESSION['order_number'] = $payment['order_number'];
        $_SESSION['total_amount'] = $payment['amount'];
        
        // Update order status to paid
        $paymentSystem->updateOrderStatus($payment['order_id'], 'paid');
        
        // ✅✅✅ SEND EMAIL RECEIPT FOR GCASH/MAYA PAYMENTS ✅✅✅
        $customer_email = $payment['customer_email'] ?? '';
        $customer_name = $payment['customer_name'] ?? 'Customer';
        
        if(!empty($customer_email)) {
            $orderDetails = [
                'order_id' => $payment['order_number'],
                'order_date' => date('F j, Y g:i A'),
                'customer_email' => $customer_email,
                'items' => json_decode($payment['products_json'], true) ?? [
                    ['name' => $payment['product_name'], 'quantity' => 1, 'price' => $payment['amount'], 'total' => $payment['amount']]
                ],
                'total_amount' => $payment['amount'],
                'payment_method' => strtoupper($payment['payment_method']),
                'payment_reference' => $reference
            ];
            
            // Tawagin ang email function
            $emailResult = sendReceiptEmail($customer_email, $customer_name, $orderDetails);
            
            if($emailResult['success']) {
                $email_message = "<div class='alert success'>✅ Receipt sent to: $customer_email</div>";
            } else {
                $email_message = "<div class='alert warning'>⚠️ Payment successful but email failed: " . $emailResult['message'] . "</div>";
            }
        } else {
            $email_message = "<div class='alert warning'>⚠️ Payment successful but no email provided for receipt</div>";
        }
    }
}

// Check payment status
$status_class = $payment['status'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Instructions</title>
    <link rel="stylesheet" href="style.css">
    <style>
    /* Your existing CSS styles remain the same */
    .payment-method-tabs {
        display: flex;
        margin: 20px 0;
        border-bottom: 2px solid #ddd;
    }
    .payment-tab {
        padding: 15px 30px;
        background: #f8f9fa;
        border: none;
        border-bottom: 3px solid transparent;
        cursor: pointer;
        font-size: 1.1em;
        font-weight: bold;
        transition: all 0.3s ease;
        flex: 1;
        text-align: center;
    }
    .payment-tab.active {
        background: white;
        border-bottom: 3px solid #0077B6;
        color: #0077B6;
    }
    .payment-tab.gcash-tab.active {
        border-bottom-color: #0077B6;
        color: #0077B6;
    }
    .payment-tab.maya-tab.active {
        border-bottom-color: #00A3FF;
        color: #00A3FF;
    }
    .payment-content {
        display: none;
    }
    .payment-content.active {
        display: block;
    }
    .qr-section {
        background: linear-gradient(135deg, #0077B6, #00A2E8);
        color: white;
        padding: 25px;
        border-radius: 15px;
        margin: 20px 0;
        box-shadow: 0 5px 15px rgba(0, 119, 182, 0.3);
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .maya-section {
        background: linear-gradient(135deg, #00A3FF, #0056B3);
    }
    .qr-section h3 {
        margin-bottom: 20px;
        font-size: 1.5em;
        text-align: center;
        width: 100%;
    }
    
    .payment-amount-badge {
        background: #000000;
        color: white;
        padding: 15px 25px;
        border-radius: 25px;
        font-size: 1.3em;
        font-weight: bold;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        min-width: 180px;
        text-align: center;
        margin-bottom: 20px;
    }
    
    .qr-image-container {
        background: white;
        padding: 20px;
        border-radius: 12px;
        display: inline-block;
        margin: 10px 0;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    .qr-image-container img {
        max-width: 280px;
        height: auto;
        border-radius: 8px;
        display: block;
    }
    .gcash-section .qr-image-container img {
        border: 3px solid #0077B6;
    }
    .maya-section .qr-image-container img {
        border: 3px solid #00A3FF;
    }
    .account-details {
        background: rgba(255, 255, 255, 0.1);
        padding: 15px;
        border-radius: 8px;
        margin: 15px 0;
        text-align: left;
        width: 100%;
    }
    .info-item {
        margin: 8px 0;
        padding: 8px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 5px;
    }
    
    .instruction-method {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin: 10px 0;
        border-left: 4px solid #0077B6;
    }
    .maya-instruction {
        border-left-color: #00A3FF;
    }

    .demo-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin: 20px 0;
        border-left: 4px solid #28a745;
        text-align: center;
    }

    .btn-success {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        border: none;
        padding: 15px 30px;
        border-radius: 8px;
        font-size: 1.2em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }

    /* MALAKING NOTIFICATION */
    .big-notification {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        z-index: 10000;
        width: 90%;
        max-width: 500px;
        animation: popIn 0.6s ease;
        border: 5px solid #28a745;
        overflow: hidden;
    }

    .notification-header {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        padding: 30px 20px;
        text-align: center;
    }

    .notification-header .icon {
        font-size: 4em;
        margin-bottom: 15px;
    }

    .notification-header h2 {
        font-size: 2em;
        margin: 0;
        font-weight: bold;
    }

    .notification-body {
        padding: 30px;
    }

    .order-details {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin: 20px 0;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        margin: 10px 0;
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: bold;
        color: #555;
    }

    .detail-value {
        font-weight: bold;
        color: #333;
    }

    .notification-actions {
        text-align: center;
        margin-top: 25px;
    }

    .btn-close {
        background: linear-gradient(135deg, #6c757d, #545b62);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-size: 1.1em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-close:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
    }

    .overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.7);
        z-index: 9999;
        animation: fadeIn 0.3s ease;
    }

    @keyframes popIn {
        0% {
            transform: translate(-50%, -50%) scale(0.5);
            opacity: 0;
        }
        100% {
            transform: translate(-50%, -50%) scale(1);
            opacity: 1;
        }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .success-actions {
        background: #d4edda;
        border: 1px solid #c3e6cb;
        padding: 20px;
        border-radius: 10px;
        margin: 20px 0;
        text-align: center;
    }

    .btn-primary {
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
        padding: 12px 25px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        margin: 5px;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
    }

    .btn-secondary {
        background: linear-gradient(135deg, #6c757d, #545b62);
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        margin: 5px;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
    }

    .btn-dashboard {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 12px 25px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        margin: 5px;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-dashboard:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }

    .payment-status {
        padding: 20px;
        border-radius: 10px;
        margin: 20px 0;
    }

    .status-pending {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        color: #856404;
    }

    .status-paid {
        background: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
    }

    .success-badge {
        background: #28a745;
        color: white;
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 0.9em;
        display: inline-block;
        margin-top: 10px;
    }

    .action-buttons {
        margin-top: 20px;
        text-align: center;
    }
    
    .alert {
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 15px;
        font-weight: bold;
    }
    .alert.success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .alert.warning {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }
    .alert.error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💰 Payment Instructions</h1>
            <p>Complete your payment via <?php echo strtoupper($payment['payment_method']); ?></p>
        </div>
        
        <?php 
        echo $message ?? ''; 
        echo $email_message ?? '';
        ?>
        
        <div class="payment-details">
            <div class="detail-card">
                <h3>Order Information</h3>
                <div class="detail-row">
                    <span>Order Number:</span>
                    <strong><?php echo $payment['order_number']; ?></strong>
                </div>
                <div class="detail-row">
                    <span>Customer:</span>
                    <strong><?php echo $payment['customer_name']; ?></strong>
                </div>
                <?php if(!empty($payment['customer_email'])): ?>
                <div class="detail-row">
                    <span>Email:</span>
                    <strong><?php echo $payment['customer_email']; ?></strong>
                </div>
                <?php endif; ?>
                <div class="detail-row">
                    <span>Product:</span>
                    <strong><?php echo $payment['product_name']; ?></strong>
                </div>
                <div class="detail-row">
                    <span>Amount to Pay:</span>
                    <strong class="amount">₱<?php echo number_format($payment['amount'], 2); ?></strong>
                </div>
            </div>
            
            <!-- PAYMENT METHOD SELECTION TABS -->
            <?php if($payment['status'] == 'pending'): ?>
            <div class="payment-method-tabs">
                <button class="payment-tab gcash-tab active" onclick="showPaymentMethod('gcash')">
                    📱 GCash Payment
                </button>
                <button class="payment-tab maya-tab" onclick="showPaymentMethod('maya')">
                    💳 Maya Payment
                </button>
            </div>

            <!-- GCASH PAYMENT CONTENT -->
            <div id="gcash-content" class="payment-content active">
                <div class="qr-section gcash-section">
                    <h3>📱 GCash QR Payment</h3>
                    
                    <div class="payment-amount-badge">
                        Amount: ₱<?php echo number_format($payment['amount'], 2); ?>
                    </div>

                    <div class="qr-image-container">
                        <?php if(file_exists($gcash_qr_image)): ?>
                            <img src="<?php echo $gcash_qr_image; ?>" alt="GCash QR Code" class="qr-image">
                        <?php else: ?>
                            <div style="padding: 50px; background: #f0f0f0; color: #666; border-radius: 8px;">
                                <p>GCash QR Code image not found</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="account-details">
                        <h4>GCash Account Information:</h4>
                        <div class="info-item">
                            <strong>Account Name:</strong> <?php echo $gcash_details['name']; ?>
                        </div>
                        <div class="info-item">
                            <strong>Mobile Number:</strong> <?php echo $gcash_details['mobile']; ?>
                        </div>
                        <div class="info-item">
                            <strong>User ID:</strong> <?php echo $gcash_details['user_id']; ?>
                        </div>
                        <div class="info-item" style="background: rgba(255, 107, 0, 0.3);">
                            <strong>Note:</strong> <?php echo $gcash_details['note']; ?>
                        </div>
                    </div>
                </div>

                <div class="instructions-section">
                    <h3>📋 How to Pay with GCash</h3>
                    
                    <div class="instruction-method">
                        <h4>Method 1: Scan QR Code (Recommended)</h4>
                        <ol>
                            <li>Open your <strong>GCash app</strong></li>
                            <li>Tap on the <strong>"Scan"</strong> button</li>
                            <li>Point your camera at the QR code above</li>
                            <li>Verify the amount: <strong>₱<?php echo number_format($payment['amount'], 2); ?></strong></li>
                            <li>Enter your <strong>MPIN</strong> to confirm payment</li>
                            <li>Wait for the payment confirmation</li>
                        </ol>
                    </div>

                    <div class="instruction-method">
                        <h4>Method 2: Send to Mobile Number</h4>
                        <ol>
                            <li>Open your <strong>GCash app</strong></li>
                            <li>Tap on <strong>"Send Money"</strong></li>
                            <li>Select <strong>"To Another GCash User"</strong></li>
                            <li>Enter mobile number: <strong><?php echo $gcash_details['mobile']; ?></strong></li>
                            <li>Enter amount: <strong>₱<?php echo number_format($payment['amount'], 2); ?></strong></li>
                            <li>Add note: <strong><?php echo $payment['payment_code']; ?></strong></li>
                            <li>Review and confirm transaction</li>
                            <li>Enter your <strong>MPIN</strong></li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- MAYA PAYMENT CONTENT -->
            <div id="maya-content" class="payment-content">
                <div class="qr-section maya-section">
                    <h3>💳 Maya QR Payment</h3>
                    
                    <div class="payment-amount-badge">
                        Amount: ₱<?php echo number_format($payment['amount'], 2); ?>
                    </div>

                    <div class="qr-image-container">
                        <?php if(file_exists($maya_qr_image)): ?>
                            <img src="<?php echo $maya_qr_image; ?>" alt="Maya QR Code" class="qr-image">
                        <?php else: ?>
                            <div style="padding: 50px; background: #f0f0f0; color: #666; border-radius: 8px;">
                                <p>Maya QR Code image not found</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="account-details">
                        <h4>Maya Account Information:</h4>
                        <div class="info-item">
                            <strong>Account Name:</strong> <?php echo $maya_details['name']; ?>
                        </div>
                        <div class="info-item">
                            <strong>Username:</strong> <?php echo $maya_details['username']; ?>
                        </div>
                        <div class="info-item">
                            <strong>Mobile Number:</strong> <?php echo $maya_details['mobile']; ?>
                        </div>
                        <div class="info-item" style="background: rgba(255, 107, 0, 0.3);">
                            <strong>Note:</strong> <?php echo $maya_details['note']; ?>
                        </div>
                    </div>
                </div>

                <div class="instructions-section">
                    <h3>📋 How to Pay with Maya</h3>
                    
                    <div class="instruction-method maya-instruction">
                        <h4>Method 1: Scan QR Code (Recommended)</h4>
                        <ol>
                            <li>Open your <strong>Maya app</strong></li>
                            <li>Tap on the <strong>"Scan to Pay"</strong> button</li>
                            <li>Point your camera at the QR code above</li>
                            <li>Verify the amount: <strong>₱<?php echo number_format($payment['amount'], 2); ?></strong></li>
                            <li>Enter your <strong>MPIN</strong> to confirm payment</li>
                            <li>Wait for the payment confirmation</li>
                        </ol>
                    </div>

                    <div class="instruction-method maya-instruction">
                        <h4>Method 2: Send to Username/Mobile</h4>
                        <ol>
                            <li>Open your <strong>Maya app</strong></li>
                            <li>Tap on <strong>"Send Money"</strong></li>
                            <li>Select <strong>"To Maya User"</strong></li>
                            <li>Enter username: <strong><?php echo $maya_details['username']; ?></strong></li>
                            <li>Or enter mobile number: <strong><?php echo $maya_details['mobile']; ?></strong></li>
                            <li>Enter amount: <strong>₱<?php echo number_format($payment['amount'], 2); ?></strong></li>
                            <li>Add note: <strong><?php echo $payment['payment_code']; ?></strong></li>
                            <li>Review and confirm transaction</li>
                            <li>Enter your <strong>MPIN</strong></li>
                        </ol>
                    </div>
                </div>
            </div>

           
            <?php endif; ?>
            
            <div class="payment-status status-<?php echo $status_class; ?>">
                <h4>Payment Status: <?php echo strtoupper($status_class); ?></h4>
                <?php if($payment['status'] == 'paid'): ?>
                    <p>Reference: <?php echo $payment['payment_reference']; ?></p>
                    <p>Paid at: <?php echo date('M j, Y g:i A', strtotime($payment['paid_at'])); ?></p>
                    <div class="success-badge">✅ Payment Verified</div>
                <?php endif; ?>
            </div>
            
            <?php if($payment['status'] == 'pending'): ?>
                <div class="demo-section">
                    <form method="POST" id="paymentForm">
                        <button type="submit" name="confirm_payment" class="btn-success">
                            ✅ Simulate Successful Payment
                        </button>
                    </form>
                    <div class="action-buttons">
                        <a href="index.php" class="btn-secondary">← Back to Home</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="success-actions">
                    <a href="index.php" class="btn-primary">🛒 Place New Order</a>
                    <a href="../index.html" class="btn-secondary">🏠 Back to Home</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- MALAKING NOTIFICATION - REKTA POP UP AGAD -->
    <?php if($show_success_notification): ?>
    <div class="overlay" id="overlay"></div>
    <div class="big-notification" id="bigNotification">
        <div class="notification-header">
            <div class="icon">🎉</div>
            <h2>Payment Successful!</h2>
        </div>
        <div class="notification-body">
            <div class="order-details">
                <div class="detail-item">
                    <span class="detail-label">Order Number:</span>
                    <span class="detail-value"><?php echo $payment['order_number']; ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Customer:</span>
                    <span class="detail-value"><?php echo $payment['customer_name']; ?></span>
                </div>
                <?php if(!empty($payment['customer_email'])): ?>
                <div class="detail-item">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value"><?php echo $payment['customer_email']; ?></span>
                </div>
                <?php endif; ?>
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
                    <span class="detail-value"><?php echo strtoupper($payment['payment_method']); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Reference:</span>
                    <span class="detail-value"><?php echo $payment['payment_reference']; ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Paid At:</span>
                    <span class="detail-value"><?php echo date('M j, Y g:i A'); ?></span>
                </div>
            </div>
            
            <!-- Email Status in Notification -->
            <?php if(!empty($email_message)): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin: 15px 0; text-align: center;">
                <?php echo str_replace(['<div class="alert success">', '</div>'], '', $email_message); ?>
            </div>
            <?php endif; ?>
            
            <div class="notification-actions">
                <a href="index.php" class="btn-dashboard"> Back to Menu </a>
                <button class="btn-close" onclick="closeNotification()">Close</button>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script>
    function showPaymentMethod(method) {
        // Hide all content
        document.querySelectorAll('.payment-content').forEach(content => {
            content.classList.remove('active');
        });
        
        // Remove active class from all tabs
        document.querySelectorAll('.payment-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Show selected content
        document.getElementById(method + '-content').classList.add('active');
        
        // Activate selected tab
        document.querySelector('.' + method + '-tab').classList.add('active');
    }

    function closeNotification() {
        const overlay = document.getElementById('overlay');
        const notification = document.getElementById('bigNotification');
        
        if (overlay) overlay.remove();
        if (notification) notification.remove();
        
        // Refresh the page to show updated status
        setTimeout(() => {
            window.location.reload();
        }, 300);
    }

    // Auto-close notification after 10 seconds
    <?php if($show_success_notification): ?>
    setTimeout(() => {
        closeNotification();
    }, 10000);
    <?php endif; ?>

    // Prevent form resubmission on page refresh
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
    </script>
</body>
</html>