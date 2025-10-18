<?php
header('Content-Type: application/json');
include 'config.php';

// Allow CORS for AJAX requests
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

$database = new Database();
$db = $database->getConnection();
$paymentSystem = new PaymentSystem($db);

try {
    // Get payment code from GET or POST
    $payment_code = $_GET['code'] ?? $_POST['code'] ?? '';
    
    if(empty($payment_code)) {
        throw new Exception("Payment code is required");
    }
    
    // Get payment details
    $payment = $paymentSystem->getPayment($payment_code);
    
    if(!$payment) {
        throw new Exception("Payment not found");
    }
    
    // Check if payment is expired (24 hours)
    $created_time = strtotime($payment['created_at']);
    $current_time = time();
    $hours_passed = ($current_time - $created_time) / 3600;
    
    if($hours_passed > 24 && $payment['status'] == 'pending') {
        $paymentSystem->updatePaymentStatus($payment_code, 'expired');
        $payment['status'] = 'expired';
    }
    
    // Prepare response
    $response = [
        'success' => true,
        'payment' => [
            'payment_code' => $payment['payment_code'],
            'payment_method' => $payment['payment_method'],
            'amount' => $payment['amount'],
            'status' => $payment['status'],
            'customer_number' => $payment['customer_number'],
            'payment_reference' => $payment['payment_reference'],
            'order_number' => $payment['order_number'],
            'product_name' => $payment['product_name'],
            'created_at' => $payment['created_at'],
            'paid_at' => $payment['paid_at'],
            'is_expired' => $hours_passed > 24
        ]
    ];
    
    echo json_encode($response);
    
} catch(Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>