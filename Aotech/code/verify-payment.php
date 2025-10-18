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

if($_POST && isset($_POST['verify_payment'])) {
    try {
        $reference_number = $_POST['reference_number'];
        
        if(empty($reference_number)) {
            throw new Exception("Please enter reference number");
        }
        
        // Simulate payment verification (In real system, connect to GCash/Maya API)
        $is_verified = $this->verifyWithPaymentProvider(
            $payment['payment_method'],
            $payment['customer_payment_number'],
            $payment['amount'],
            $reference_number
        );
        
        if($is_verified) {
            $paymentSystem->updatePaymentStatus($_SESSION['payment_code'], 'paid', $reference_number);
            $message = "success";
            $payment = $paymentSystem->getPayment($_SESSION['payment_code']);
        } else {
            throw new Exception("Payment verification failed. Please check your reference number.");
        }
        
    } catch(Exception $e) {
        $message = "<div class='alert error'>" . $e->getMessage() . "</div>";
    }
}

// Simulated payment verification (Replace with real API)
private function verifyWithPaymentProvider($method, $customer_number, $amount, $reference) {
    // In real system, connect to GCash/Maya API here
    // For demo, we'll simulate verification
    
    // Check if reference number looks valid
    if(strlen($reference) >= 6 && is_numeric($reference)) {
        return true;
    }
    return false;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Verify Payment</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ Verify Your Payment</h1>
            <p>Enter reference number from <?php echo strtoupper($payment['payment_method']); ?></p>
        </div>
        
        <?php echo $message ?? ''; ?>
        
        <div class="payment-instructions">
            <div class="instruction-card">
                <h3>📱 You Should Have Received:</h3>
                <div class="instruction-details">
                    <p><strong>From:</strong> <?php echo $payment['customer_payment_number']; ?> (Your Number)</p>
                    <p><strong>To:</strong> <?php echo $payment['customer_number']; ?> (Our <?php echo strtoupper($payment['payment_method']); ?>)</p>
                    <p><strong>Amount:</strong> ₱<?php echo number_format($payment['amount'], 2); ?></p>
                    <p><strong>Reference Code:</strong> <?php echo $payment['payment_code']; ?></p>
                </div>
            </div>
            
            <?php if($payment['status'] == 'pending'): ?>
            <form method="POST" class="verification-form">
                <div class="form-group">
                    <label>Enter Reference Number from <?php echo strtoupper($payment['payment_method']); ?></label>
                    <input type="text" name="reference_number" required 
                           placeholder="Enter 6-digit reference number">
                    <small>Check your <?php echo $payment['payment_method']; ?> app for the transaction reference number</small>
                </div>
                
                <button type="submit" name="verify_payment" class="btn-success">
                    ✅ Verify Payment
                </button>
            </form>
            <?php else: ?>
            <div class="payment-status status-<?php echo $payment['status']; ?>">
                <h3>Payment Verified! 🎉</h3>
                <p>Reference: <?php echo $payment['payment_reference']; ?></p>
                <p>Thank you for your payment!</p>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="help-section">
            <h4>Need Help?</h4>
            <p>If you don't see the reference number:</p>
            <ol>
                <li>Open your <?php echo $payment['payment_method']; ?> app</li>
                <li>Go to Transaction History</li>
                <li>Look for transaction to <?php echo $payment['customer_number']; ?></li>
                <li>Copy the reference number</li>
            </ol>
        </div>
    </div>
</body>
</html>