<?php
session_start();
include 'config.php';

if(!isset($_SESSION['order_id'])) {
    header("Location: index.php");
    exit;
}

if($_POST && isset($_POST['payment_method'])) {
    $database = new Database();
    $db = $database->getConnection();
    $paymentSystem = new PaymentSystem($db);
    
    try {
        $payment_method = $_POST['payment_method'];
        
        // Use a default customer number since we removed the input
        $customer_number = "09" . rand(100000000, 999999999);
        
        // If cash payment, show cash payment form
        if($payment_method === 'cash') {
            $payment = $paymentSystem->createPayment(
                $_SESSION['order_id'], 
                $_SESSION['total_amount'], 
                $payment_method,
                $customer_number
            );
            
            if($payment) {
                $_SESSION['payment_code'] = $payment['payment_code'];
                $_SESSION['selected_payment_method'] = $payment_method;
                
                // Redirect to cash payment form
                header("Location: cash-payment.php");
                exit;
            }
        } else {
            // For GCash and Maya, proceed as normal
            $payment = $paymentSystem->createPayment(
                $_SESSION['order_id'], 
                $_SESSION['total_amount'], 
                $payment_method,
                $customer_number
            );
            
            if($payment) {
                $_SESSION['payment_code'] = $payment['payment_code'];
                $_SESSION['selected_payment_method'] = $payment_method;
                
                header("Location: process-payment.php");
                exit;
            }
        }
    } catch(Exception $e) {
        $message = "<div class='alert error'>Error: " . $e->getMessage() . "</div>";
    }
}

$database = new Database();
$db = $database->getConnection();

// Get owner's GCash/Maya numbers
$query = "SELECT * FROM payment_providers WHERE is_active = TRUE";
$stmt = $db->prepare($query);
$stmt->execute();
$providers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$gcash_numbers = array_filter($providers, function($p) { return $p['name'] == 'GCash'; });
$maya_numbers = array_filter($providers, function($p) { return $p['name'] == 'Maya'; });
?>
<!DOCTYPE html>
<html>
<head>
    <title>Select Payment Method</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .payment-method-options {
            display: flex;
            gap: 15px;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        .payment-option {
            flex: 1;
            min-width: 200px;
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .payment-option:hover {
            border-color: #0077B6;
            background: #f8f9fa;
        }
        .payment-option.selected {
            border-color: #0077B6;
            background: #0077B6;
            color: white;
        }
        .payment-option.maya.selected {
            border-color: #00A3FF;
            background: #00A3FF;
        }
        .payment-option.cash.selected {
            border-color: #28a745;
            background: #28a745;
        }
        .payment-icon {
            font-size: 2em;
            margin-bottom: 10px;
        }
        .owner-number-card {
            background: #f8f9fa;
            border: 2px solid #0077B6;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .maya-card {
            border-color: #00A3FF;
        }
        .cash-card {
            border-color: #28a745;
            background: #f8fff9;
        }
        .owner-number {
            font-size: 1.5em;
            font-weight: bold;
            color: #0077B6;
            margin-bottom: 10px;
        }
        .maya-number {
            color: #00A3FF;
        }
        .cash-number {
            color: #28a745;
        }
        .account-name {
            display: block;
            font-size: 0.9em;
            color: #666;
            margin-top: 5px;
        }
        .note {
            color: #666;
            font-size: 0.9em;
            margin-top: 10px;
        }
        .hidden {
            display: none;
        }
        .continue-btn {
            background: #0077B6;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .continue-btn.maya-btn {
            background: #00A3FF;
        }
        .continue-btn.cash-btn {
            background: #28a745;
        }
        .continue-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .cash-instructions {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .cash-instructions h4 {
            color: #155724;
            margin-bottom: 10px;
        }
        .cash-instructions ul {
            color: #155724;
            margin: 0;
            padding-left: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💰 Select Payment Method</h1>
            <p>Order: <?php echo $_SESSION['order_number']; ?> | Amount: ₱<?php echo number_format($_SESSION['total_amount'], 2); ?></p>
        </div>
        
        <?php echo $message ?? ''; ?>
        
        <form method="POST" class="payment-form">
            <div class="form-group">
                <label><strong>Choose how you want to pay:</strong></label>
                <div class="payment-method-options">
                    <div class="payment-option" onclick="selectPaymentMethod('gcash')">
                        <div class="payment-icon">📱</div>
                        <h3>GCash</h3>
                        <p>Pay via GCash QR or Send Money</p>
                    </div>
                    <div class="payment-option" onclick="selectPaymentMethod('maya')">
                        <div class="payment-icon">💳</div>
                        <h3>Maya</h3>
                        <p>Pay via Maya QR or Send Money</p>
                    </div>
                    <div class="payment-option" onclick="selectPaymentMethod('cash')">
                        <div class="payment-icon">💵</div>
                        <h3>Cash</h3>
                        <p>Pay thru cash in owner</p>
                    </div>
                </div>
                <input type="hidden" name="payment_method" id="paymentMethod" required>
            </div>
            
            <!-- GCash/Maya Payment Info -->
            <div class="owner-info hidden" id="digitalPaymentInfo">
                <h3>Send Payment to Our Number:</h3>
                <div class="owner-number-card" id="ownerCard">
                    <div class="owner-number" id="ownerNumber">096494305533</div>
                    <span class="account-name" id="accountName">JIE JAI COE</span>
                    <p class="note">📱 <strong>This number will receive payment notification</strong></p>
                </div>
                
                <div class="payment-instructions">
                    <h4>📋 How to Pay:</h4>
                    <ul>
                        <li>Open your <strong id="appName">GCash</strong> app</li>
                        <li>Send payment to the number above</li>
                        <li>Amount: <strong>₱<?php echo number_format($_SESSION['total_amount'], 2); ?></strong></li>
                        <li>You will receive payment instructions on the next page</li>
                    </ul>
                </div>
            </div>
            
            <!-- Cash Payment Info -->
            <div class="owner-info hidden" id="cashPaymentInfo">
                <div class="cash-instructions">
                    <h4>💰 Cash Payment Instructions</h4>
                    <ul>
                        <li><strong>Pay with cash</strong> into owner </li>
                        <li><strong></strong></li>
                        <li>Exact amount: <strong>₱<?php echo number_format($_SESSION['total_amount'], 2); ?></strong></li>
                        <li>Have your order number ready: <strong><?php echo $_SESSION['order_number']; ?></strong></li>
                        <li>Your order will be prepared immediately</li>
                        <li>Payment status will be marked as <strong>CASH</strong></li>
                    </ul>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="button" onclick="window.history.back()" class="btn-secondary">← Back to Order</button>
                <button type="submit" class="continue-btn hidden" id="submitBtn">Continue to GCash Payment →</button>
            </div>
        </form>
    </div>

    <script>
        function selectPaymentMethod(method) {
            // Remove selected class from all options
            document.querySelectorAll('.payment-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            const selectedOption = event.currentTarget;
            selectedOption.classList.add('selected');
            if(method === 'maya') {
                selectedOption.classList.add('maya');
            } else if(method === 'cash') {
                selectedOption.classList.add('cash');
            }
            
            // Set hidden input value
            document.getElementById('paymentMethod').value = method;
            
            // Show appropriate info based on method
            const digitalInfo = document.getElementById('digitalPaymentInfo');
            const cashInfo = document.getElementById('cashPaymentInfo');
            const submitBtn = document.getElementById('submitBtn');
            
            digitalInfo.classList.add('hidden');
            cashInfo.classList.add('hidden');
            submitBtn.classList.remove('hidden');
            
            // Update owner number and details based on selected method
            const ownerNumber = document.getElementById('ownerNumber');
            const accountName = document.getElementById('accountName');
            const appName = document.getElementById('appName');
            const ownerCard = document.getElementById('ownerCard');
            const continueBtn = document.getElementById('submitBtn');
            
            if(method === 'gcash') {
                digitalInfo.classList.remove('hidden');
                ownerNumber.textContent = '096494305533';
                ownerNumber.className = 'owner-number';
                accountName.textContent = 'LO*D FR****S T.';
                appName.textContent = 'GCash';
                ownerCard.className = 'owner-number-card';
                continueBtn.textContent = 'Continue to GCash Payment →';
                continueBtn.className = 'continue-btn';
            } else if(method === 'maya') {
                digitalInfo.classList.remove('hidden');
                ownerNumber.textContent = '09943167881';
                ownerNumber.className = 'owner-number maya-number';
                accountName.textContent = 'JESSIAH REPUYA';
                appName.textContent = 'Maya';
                ownerCard.className = 'owner-number-card maya-card';
                continueBtn.textContent = 'Continue to Maya Payment →';
                continueBtn.className = 'continue-btn maya-btn';
            } else if(method === 'cash') {
                cashInfo.classList.remove('hidden');
                continueBtn.textContent = 'Continue to Cash Payment →';
                continueBtn.className = 'continue-btn cash-btn';
            }
        }
    </script>
</body>
</html>