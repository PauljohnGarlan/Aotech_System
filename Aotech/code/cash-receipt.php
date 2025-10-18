<?php
session_start();
include 'config.php';

if(!isset($_SESSION['cash_receipt'])) {
    header("Location: index.php");
    exit;
}

$receipt = $_SESSION['cash_receipt'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cash Receipt</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .receipt-container {
            max-width: 400px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .receipt-header {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 25px;
            text-align: center;
        }
        .receipt-header .icon {
            font-size: 3em;
            margin-bottom: 10px;
        }
        .receipt-header h1 {
            margin: 0;
            font-size: 1.8em;
        }
        .receipt-body {
            padding: 25px;
        }
        .receipt-item {
            display: flex;
            justify-content: space-between;
            margin: 12px 0;
            padding: 8px 0;
            border-bottom: 1px dashed #dee2e6;
        }
        .receipt-item.total {
            border-bottom: 2px solid #495057;
            font-weight: bold;
            font-size: 1.1em;
        }
        .receipt-item.change {
            background: #d4edda;
            margin: 15px -25px;
            padding: 15px 25px;
            border: none;
            font-weight: bold;
            color: #155724;
        }
        .receipt-divider {
            border-top: 2px dashed #495057;
            margin: 20px 0;
        }
        .receipt-footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #6c757d;
            font-size: 0.9em;
        }
        .action-buttons {
            margin-top: 25px;
            text-align: center;
        }
        .btn-print {
            background: #0077B6;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin: 5px;
            transition: all 0.3s ease;
        }
        .btn-new-order {
            background: #28a745;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin: 5px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-dashboard {
            background: #0077B6;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin: 5px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-dashboard:hover {
            background: #005a8f;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 119, 182, 0.3);
        }
        .btn-new-order:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        .btn-print:hover {
            background: #005a8f;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 119, 182, 0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="receipt-container">
            <div class="receipt-header">
                <div class="icon">💰</div>
                <h1>CASH PAYMENT RECEIPT</h1>
                <p>Order: <?php echo $receipt['order_number']; ?></p>
            </div>
            
            <div class="receipt-body">
                <div class="receipt-item">
                    <span>Product:</span>
                    <span><?php echo $receipt['product_name']; ?></span>
                </div>
                
                <div class="receipt-divider"></div>
                
                <div class="receipt-item">
                    <span>Total Amount:</span>
                    <span>₱<?php echo number_format($receipt['total_amount'], 2); ?></span>
                </div>
                
                <div class="receipt-item">
                    <span>Amount Paid:</span>
                    <span>₱<?php echo number_format($receipt['amount_paid'], 2); ?></span>
                </div>
                
                <div class="receipt-item change">
                    <span>CHANGE:</span>
                    <span>₱<?php echo number_format($receipt['change'], 2); ?></span>
                </div>
                
                <div class="receipt-divider"></div>
                
                <div class="receipt-item">
                    <span>Payment Method:</span>
                    <span>CASH</span>
                </div>
                
               <div class="receipt-item">
                <span>Date & Time:</span>
                <span id="realtime-clock"><?php echo date('F j, Y g:i A'); ?></span>
            </div>
                            
                <div class="receipt-item">
                    <span>Status:</span>
                    <span style="color: #28a745; font-weight: bold;">PAID</span>
                </div>
            </div>
            
            <div class="receipt-footer">
                <p>Thank you for your order!<br>Please keep this receipt.</p>
            </div>
        </div>
        
        <div class="action-buttons">   
            <a href="index.php" class="btn-new-order">🛒 New Order</a>
        </div>
    </div>

    <script>
    

// Real-time clock function
function updateRealTime() {
    const now = new Date();
    
    // Format time: 5:50 PM
    const time = now.toLocaleTimeString('en-US', { 
        hour: 'numeric', 
        minute: '2-digit',
        hour12: true 
    });
    
    // Format date: October 15, 2025
    const date = now.toLocaleDateString('en-US', { 
        month: 'long', 
        day: 'numeric', 
        year: 'numeric'
    });
    
    // Update ONLY the date and time part (not the label)
    document.getElementById('realtime-clock').textContent = `${date} ${time}`;
}

// Update every second
setInterval(updateRealTime, 1000);

// Initial call
updateRealTime();
</script>

</body>
</html>