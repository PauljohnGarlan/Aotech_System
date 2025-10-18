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

// Check if customer_name exists, if not set a default value
$customer_name = $payment['customer_name'] ?? 'Customer';
$customer_email = $payment['customer_email'] ?? ''; // KUNIN ANG EMAIL NG CUSTOMER

if($_POST && isset($_POST['amount_paid'])) {
    try {
        $amount_paid = floatval($_POST['amount_paid']);
        $total_amount = floatval($payment['amount']);
        
        if($amount_paid < $total_amount) {
            throw new Exception("Amount paid cannot be less than total amount!");
        }
        
        $change = $amount_paid - $total_amount;
        
        // Update payment with cash details
        $reference = 'CASH-' . date('YmdHis');
        $paymentSystem->updatePaymentStatus($_SESSION['payment_code'], 'paid', $reference);
        
        // Create cash receipt record
        $query = "INSERT INTO cash_receipts (payment_code, total_amount, amount_paid, change_amount, receipt_data) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        
        $receipt_data = json_encode([
            'order_number' => $payment['order_number'],
            'product_name' => $payment['product_name'],
            'customer_name' => $customer_name,
            'customer_email' => $customer_email,
            'total_amount' => $total_amount,
            'amount_paid' => $amount_paid,
            'change_amount' => $change,
            'paid_at' => date('Y-m-d H:i:s')
        ]);
        
        $stmt->execute([
            $_SESSION['payment_code'],
            $total_amount,
            $amount_paid,
            $change,
            $receipt_data
        ]);
        
        // ✅✅✅ SEND EMAIL RECEIPT - DITO LANG SA CASH PAYMENT ✅✅✅
        if(!empty($customer_email)) {
            $orderDetails = [
                'order_id' => $payment['order_number'],
                'order_date' => date('F j, Y g:i A'),
                'customer_email' => $customer_email,
                'items' => json_decode($payment['products_json'], true) ?? [
                    ['name' => $payment['product_name'], 'quantity' => 1, 'price' => $total_amount, 'total' => $total_amount]
                ],
                'total_amount' => $total_amount,
                'amount_paid' => $amount_paid,
                'change_amount' => $change
            ];
            
            // Tawagin ang email function
            $emailResult = sendReceiptEmail($customer_email, $customer_name, $orderDetails);
            
            if($emailResult['success']) {
                $email_message = "<div class='alert success'>✅ Receipt sent to: $customer_email</div>";
            } else {
                $email_message = "<div class='alert warning'>⚠️ Order completed but email failed: " . $emailResult['message'] . "</div>";
            }
        } else {
            $email_message = "<div class='alert warning'>⚠️ Order completed but no email provided for receipt</div>";
        }
        
        // Create notification for owner dashboard
        $notification_message = "💰 CASH PAYMENT RECEIVED\n";
        $notification_message .= "Order: " . $payment['order_number'] . "\n";
        $notification_message .= "Amount: ₱" . number_format($total_amount, 2) . "\n";
        $notification_message .= "Paid: ₱" . number_format($amount_paid, 2) . "\n";
        $notification_message .= "Change: ₱" . number_format($change, 2) . "\n";
        $notification_message .= "Customer: " . $customer_name;
        
        $paymentSystem->createOwnerNotification($notification_message);
        
        $_SESSION['cash_receipt'] = [
            'total_amount' => $total_amount,
            'amount_paid' => $amount_paid,
            'change' => $change,
            'order_number' => $payment['order_number'],
            'product_name' => $payment['product_name'],
            'customer_name' => $customer_name,
            'customer_email' => $customer_email,
            'email_sent' => !empty($customer_email)
        ];
        
        header("Location: cash-receipt.php");
        exit;
        
    } catch(Exception $e) {
        $message = "<div class='alert error'>" . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cash Payment</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cash-payment-container {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
        }
        .order-summary {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .summary-item:last-child {
            border-bottom: none;
        }
        .total-amount {
            font-size: 1.5em;
            font-weight: bold;
            color: #28a745;
            text-align: center;
            margin: 15px 0;
        }
        .amount-input {
            font-size: 1.3em;
            padding: 15px;
            text-align: center;
            border: 2px solid #0077B6;
            border-radius: 8px;
            width: 100%;
            margin: 10px 0;
        }
        .change-display {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            text-align: center;
            display: none;
        }
        .change-amount {
            font-size: 1.4em;
            font-weight: bold;
            color: #155724;
        }
        .btn-confirm {
            background: #28a745;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            margin: 10px 5px;
            transition: all 0.3s ease;
        }
        .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .alert.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
        .btn-secondary {
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background: #545b62;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="cash-payment-container">
            <div class="header">
                <h1>💰 Cash Payment</h1>
                <p>Enter the amount paid by customer</p>
            </div>
            
            <?php 
            echo $message ?? ''; 
            echo $email_message ?? '';
            ?>
            
            <div class="order-summary">
                <h3>Order Summary</h3>
                <div class="summary-item">
                    <span>Order Number:</span>
                    <strong><?php echo $payment['order_number']; ?></strong>
                </div>
                <div class="summary-item">
                    <span>Product:</span>
                    <strong><?php echo $payment['product_name']; ?></strong>
                </div>
                <div class="summary-item">
                    <span>Customer:</span>
                    <strong><?php echo $customer_name; ?></strong>
                </div>
                <?php if(!empty($customer_email)): ?>
                <div class="summary-item">
                    <span>Email:</span>
                    <strong><?php echo $customer_email; ?></strong>
                </div>
                <?php endif; ?>
                <div class="total-amount">
                    Total Amount: ₱<?php echo number_format($payment['amount'], 2); ?>
                </div>
            </div>
            
            <form method="POST" id="cashForm">
                <div class="form-group">
                    <label for="amount_paid"><strong>Amount Paid by Customer:</strong></label>
                    <input type="number" 
                           id="amount_paid" 
                           name="amount_paid" 
                           class="amount-input" 
                           step="0.01" 
                           min="<?php echo $payment['amount']; ?>" 
                           required 
                           placeholder="0.00">
                </div>
                
                <div class="change-display" id="changeDisplay">
                    <h4>Change to Give:</h4>
                    <div class="change-amount" id="changeAmount">₱0.00</div>
                </div>
                
                <div class="form-actions" style="text-align: center;">
                    <button type="submit" class="btn-confirm" id="confirmBtn" style="display: none;">
                        ✅ Confirm Cash Payment
                    </button>
                </div>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="payment.php" class="btn-secondary">← Back to Payment Methods</a>
            </div>
        </div>
    </div>

    <script>
        function calculateChange() {
            const totalAmount = <?php echo $payment['amount']; ?>;
            const amountPaid = parseFloat(document.getElementById('amount_paid').value);
            
            if(amountPaid >= totalAmount) {
                const change = amountPaid - totalAmount;
                document.getElementById('changeAmount').textContent = '₱' + change.toFixed(2);
                document.getElementById('changeDisplay').style.display = 'block';
                document.getElementById('confirmBtn').style.display = 'inline-block';
            } else {
                document.getElementById('changeDisplay').style.display = 'none';
                document.getElementById('confirmBtn').style.display = 'none';
                alert('Amount paid must be equal to or greater than total amount!');
            }
        }
        
        // Auto-calculate when amount changes
        document.getElementById('amount_paid').addEventListener('input', calculateChange);
        
        // Focus on amount input when page loads
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('amount_paid').focus();
        });
    </script>
</body>
</html>