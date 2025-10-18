<?php
session_start();
include 'config.php';

$database = new Database();
$db = $database->getConnection();
$paymentSystem = new PaymentSystem($db);

// Test order creation
try {
    $test_data = [
        'customer_name' => 'Test Customer',
        'customer_email' => 'test@example.com', 
        'customer_phone' => '09171234567',
        'product_name' => 'Test Product',
        'quantity' => 1,
        'price' => 1000
    ];
    
    echo "<h2>Testing Order Creation...</h2>";
    $order = $paymentSystem->createOrder($test_data);
    
    if($order) {
        echo "SUCCESS: Order created!<br>";
        echo "Order ID: " . $order['order_id'] . "<br>";
        echo "Order Number: " . $order['order_number'] . "<br>";
        
        // Test payment creation
        echo "<h2>Testing Payment Creation...</h2>";
        $payment = $paymentSystem->createPayment(
            $order['order_id'],
            $order['total_amount'], 
            'gcash',
            '09171234567'
        );
        
        if($payment) {
            echo "SUCCESS: Payment created!<br>";
            echo "Payment Code: " . $payment['payment_code'] . "<br>";
        } else {
            echo "FAILED: Payment creation<br>";
        }
    } else {
        echo "FAILED: Order creation<br>";
    }
    
} catch(Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>