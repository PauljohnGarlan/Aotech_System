<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require 'email_config.php'; 

function sendReceiptEmail($customerEmail, $customerName, $orderDetails) {
    $mail = new PHPMailer(true);
    
    try {
        
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;    
        $mail->Password   = SMTP_PASSWORD; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // RECIPIENTS - KAHIT ANONG EMAIL!
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($customerEmail, $customerName);
        $mail->addReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        
        // CONTENT
        $mail->isHTML(true);
        $mail->Subject = 'Your Order Receipt - AOTECH Restaurant';
        $mail->Body    = generateReceiptHTML($customerName, $orderDetails);
        $mail->AltBody = generateReceiptText($customerName, $orderDetails);
        
        $mail->send();
        return ['success' => true, 'message' => "Receipt sent to $customerEmail"];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => "Failed to send email: " . $e->getMessage()];
    }
}

function generateReceiptHTML($customerName, $orderDetails) {
    $payment_method = $orderDetails['payment_method'] ?? 'CASH';
    $is_cash = ($payment_method === 'CASH');
    
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
            .receipt { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
            .header { text-align: center; color: #e74c3c; border-bottom: 2px solid #e74c3c; padding-bottom: 20px; margin-bottom: 20px; }
            .order-info { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; }
            .items-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            .items-table th { background: #34495e; color: white; padding: 12px; text-align: left; }
            .items-table td { padding: 12px; border-bottom: 1px solid #ddd; }
            .total { font-weight: bold; font-size: 18px; color: #e74c3c; background: #fff3cd; }
            .payment-details { background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 15px 0; }
            .cash-payment { background: #e3f2fd; }
            .gcash-payment { background: #e8f5e8; }
            .maya-payment { background: #e3f2fd; }
            .footer { text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; }
        </style>
    </head>
    <body>
        <div class="receipt">
            <div class="header">
                <h1>🍔 AOTECH JIE JAH COE</h1>
                <h2>' . ($is_cash ? 'CASH PAYMENT RECEIPT' : 'DIGITAL PAYMENT RECEIPT') . '</h2>
            </div>
            
            <div class="order-info">
                <p><strong>Order ID:</strong> #' . $orderDetails['order_id'] . '</p>
                <p><strong>Date:</strong> ' . date('F j, Y g:i A') . '</p>
                <p><strong>Customer:</strong> ' . $customerName . '</p>
                <p><strong>Email:</strong> ' . $orderDetails['customer_email'] . '</p>
            </div>
            
            <table class="items-table">
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>';
    
    foreach ($orderDetails['items'] as $item) {
        $html .= '
                <tr>
                    <td>' . htmlspecialchars($item['name']) . '</td>
                    <td>' . $item['quantity'] . '</td>
                    <td>₱' . number_format($item['price'], 2) . '</td>
                    <td>₱' . number_format($item['price'] * $item['quantity'], 2) . '</td>
                </tr>';
    }
    
    $html .= '
                <tr class="total">
                    <td colspan="3" style="text-align: right;"><strong>TOTAL AMOUNT:</strong></td>
                    <td><strong>₱' . number_format($orderDetails['total_amount'], 2) . '</strong></td>
                </tr>
            </table>';
    
    // PAYMENT DETAILS SECTION
    if($is_cash) {
        $html .= '
            <div class="payment-details cash-payment">
                <h3> Cash Payment Details</h3>
                <p><strong>Amount Paid:</strong> ₱' . number_format($orderDetails['amount_paid'], 2) . '</p>
                <p><strong>Change:</strong> ₱' . number_format($orderDetails['change_amount'], 2) . '</p>
                <p><strong>Payment Method:</strong> CASH</p>
                <p><strong>Status:</strong> <span style="color: green; font-weight: bold;">PAID</span></p>
            </div>';
    } else {
        $html .= '
            <div class="payment-details ' . strtolower($payment_method) . '-payment">
                <h3> ' . $payment_method . ' Payment Details</h3>
                <p><strong>Amount Paid:</strong> ₱' . number_format($orderDetails['total_amount'], 2) . '</p>
                <p><strong>Payment Method:</strong> ' . $payment_method . '</p>
                <p><strong>Reference Number:</strong> ' . $orderDetails['payment_reference'] . '</p>
                <p><strong>Status:</strong> <span style="color: green; font-weight: bold;">PAID</span></p>
            </div>';
    }
    
    $html .= '
            <div class="footer">
                <p><strong>Thank you for your order!</strong></p>
                <p>We hope to serve you again soon at AOTECH JIE JAH COE</p>
                <p>For questions contact: ' . SMTP_FROM_EMAIL . '</p>
                <p><small>This is an automated receipt. Please do not reply to this email.</small></p>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}

function generateReceiptText($customerName, $orderDetails) {
    $payment_method = $orderDetails['payment_method'] ?? 'CASH';
    $is_cash = ($payment_method === 'CASH');
    
    $text = "AOTECH RESTAURANT - " . ($is_cash ? "CASH PAYMENT RECEIPT" : "DIGITAL PAYMENT RECEIPT") . "\n";
    $text .= "========================================\n\n";
    $text .= "Order ID: #" . $orderDetails['order_id'] . "\n";
    $text .= "Date: " . date('F j, Y g:i A') . "\n";
    $text .= "Customer: " . $customerName . "\n";
    $text .= "Email: " . $orderDetails['customer_email'] . "\n\n";
    
    $text .= "ORDER ITEMS:\n";
    $text .= "------------\n";
    
    foreach ($orderDetails['items'] as $item) {
        $text .= $item['name'] . " x " . $item['quantity'] . " - ₱" . number_format($item['price'] * $item['quantity'], 2) . "\n";
    }
    
    $text .= "\nPAYMENT DETAILS:\n";
    $text .= "---------------\n";
    $text .= "Total Amount: ₱" . number_format($orderDetails['total_amount'], 2) . "\n";
    
    if($is_cash) {
        $text .= "Amount Paid: ₱" . number_format($orderDetails['amount_paid'], 2) . "\n";
        $text .= "Change: ₱" . number_format($orderDetails['change_amount'], 2) . "\n";
        $text .= "Payment Method: CASH\n";
    } else {
        $text .= "Payment Method: " . $payment_method . "\n";
        $text .= "Reference: " . $orderDetails['payment_reference'] . "\n";
    }
    
    $text .= "Status: PAID\n\n";
    
    $text .= "Thank you for your order!\n";
    $text .= "AOTECH Restaurant\n";
    
    return $text;
}
?>