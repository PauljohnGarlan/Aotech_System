<?php
// order_process.php
session_start();
include 'send_receipt.php';
include 'code/config.php'; // your database connection

// Kunin ang form data
$customerName = $_POST['name'] ?? 'Customer';
$customerEmail = $_POST['email'] ?? '';
$customerPhone = $_POST['phone'] ?? '';

// Dummy order items - palitan mo to sa actual cart items mo
$orderItems = [
    ['name' => 'Cheese Burger', 'quantity' => 2, 'price' => 25, 'total' => 50],
    ['name' => 'BBQ Fries', 'quantity' => 1, 'price' => 40, 'total' => 40],
    ['name' => 'Mango Shake', 'quantity' => 1, 'price' => 50, 'total' => 50]
];

$totalAmount = 140; // Calculate this from items

// Order details
$orderDetails = [
    'order_id' => 'ORD-' . time(),
    'order_date' => date('F j, Y g:i A'),
    'customer_email' => $customerEmail,
    'items' => $orderItems,
    'total_amount' => $totalAmount
];

// Send receipt
if (!empty($customerEmail)) {
    $emailResult = sendReceiptEmail($customerEmail, $customerName, $orderDetails);
    
    if ($emailResult['success']) {
        $_SESSION['message'] = "✅ Order successful! Receipt sent to $customerEmail";
    } else {
        $_SESSION['message'] = "✅ Order placed! But email failed: " . $emailResult['message'];
    }
} else {
    $_SESSION['message'] = "✅ Order placed! No email provided for receipt.";
}

header('Location: order_success.php');
exit();
?><?php
// order_process.php
session_start();
include 'send_receipt.php';
include 'code/config.php'; // your database connection

// Kunin ang form data
$customerName = $_POST['name'] ?? 'Customer';
$customerEmail = $_POST['email'] ?? '';
$customerPhone = $_POST['phone'] ?? '';

// Dummy order items - palitan mo to sa actual cart items mo
$orderItems = [
    ['name' => 'Cheese Burger', 'quantity' => 2, 'price' => 25, 'total' => 50],
    ['name' => 'BBQ Fries', 'quantity' => 1, 'price' => 40, 'total' => 40],
    ['name' => 'Mango Shake', 'quantity' => 1, 'price' => 50, 'total' => 50]
];

$totalAmount = 140; // Calculate this from items

// Order details
$orderDetails = [
    'order_id' => 'ORD-' . time(),
    'order_date' => date('F j, Y g:i A'),
    'customer_email' => $customerEmail,
    'items' => $orderItems,
    'total_amount' => $totalAmount
];

// Send receipt
if (!empty($customerEmail)) {
    $emailResult = sendReceiptEmail($customerEmail, $customerName, $orderDetails);
    
    if ($emailResult['success']) {
        $_SESSION['message'] = "✅ Order successful! Receipt sent to $customerEmail";
    } else {
        $_SESSION['message'] = "✅ Order placed! But email failed: " . $emailResult['message'];
    }
} else {
    $_SESSION['message'] = "✅ Order placed! No email provided for receipt.";
}

header('Location: order_success.php');
exit();
?>