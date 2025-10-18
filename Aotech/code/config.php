<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'payment_system';
    private $username = 'root';
    private $password = '';
    public $conn;
    
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

class PaymentSystem {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // CASH RECEIPT METHODS
    public function createCashReceipt($payment_code, $total_amount, $amount_paid, $change_amount, $receipt_data) {
        $query = "INSERT INTO cash_receipts (payment_code, total_amount, amount_paid, change_amount, receipt_data) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$payment_code, $total_amount, $amount_paid, $change_amount, $receipt_data]);
    }

    public function getCashReceipts() {
        $query = "SELECT cr.*, p.order_number, p.customer_name, p.product_name 
                  FROM cash_receipts cr 
                  JOIN payments p ON cr.payment_code = p.payment_code 
                  ORDER BY cr.created_at DESC 
                  LIMIT 50";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // DASHBOARD STATS METHOD
    public function getDashboardStats($date = null) {
        try {
            $date_condition = "";
            $params = [];
            
            if ($date) {
                $date_condition = " WHERE DATE(created_at) = :date";
                $params[':date'] = $date;
            }
            
            // Total Orders
            $query = "SELECT COUNT(*) as total_orders FROM orders" . $date_condition;
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            $total_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total_orders'];
            
            // Total Revenue
            $query = "SELECT COALESCE(SUM(total_amount), 0) as total_revenue FROM orders WHERE status = 'PAID'" . ($date ? " AND DATE(created_at) = :date" : "");
            $stmt = $this->conn->prepare($query);
            if ($date) {
                $stmt->bindValue(':date', $date);
            }
            $stmt->execute();
            $total_revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'];
            
            // Pending Payments
            $query = "SELECT COUNT(*) as pending_payments FROM orders WHERE status = 'PENDING'" . ($date ? " AND DATE(created_at) = :date" : "");
            $stmt = $this->conn->prepare($query);
            if ($date) {
                $stmt->bindValue(':date', $date);
            }
            $stmt->execute();
            $pending_payments = $stmt->fetch(PDO::FETCH_ASSOC)['pending_payments'];
            
            // Completed Orders
            $query = "SELECT COUNT(*) as completed_orders FROM orders WHERE status = 'PAID'" . ($date ? " AND DATE(created_at) = :date" : "");
            $stmt = $this->conn->prepare($query);
            if ($date) {
                $stmt->bindValue(':date', $date);
            }
            $stmt->execute();
            $completed_orders = $stmt->fetch(PDO::FETCH_ASSOC)['completed_orders'];
            
            return [
                'total_orders' => $total_orders,
                'total_revenue' => $total_revenue,
                'pending_payments' => $pending_payments,
                'completed_orders' => $completed_orders
            ];
            
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [
                'total_orders' => 0,
                'total_revenue' => 0,
                'pending_payments' => 0,
                'completed_orders' => 0
            ];
        }
    }

    // GET ALL ORDERS METHOD
    public function getAllOrders($date = null) {
        try {
            if ($date) {
                $query = "SELECT o.*, p.payment_code, p.payment_method, p.status as payment_status, 
                                 p.customer_payment_number, p.payment_reference, o.products_json 
                          FROM orders o 
                          LEFT JOIN payments p ON o.id = p.order_id 
                          WHERE DATE(o.created_at) = :date 
                          ORDER BY o.created_at DESC";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(":date", $date);
            } else {
                $query = "SELECT o.*, p.payment_code, p.payment_method, p.status as payment_status, 
                                 p.customer_payment_number, p.payment_reference, o.products_json 
                          FROM orders o 
                          LEFT JOIN payments p ON o.id = p.order_id 
                          ORDER BY o.created_at DESC";
                $stmt = $this->conn->prepare($query);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }

    // GET RECENT ORDERS METHOD
    public function getRecentOrders($limit = 10) {
        $query = "SELECT o.*, p.payment_code, p.payment_method, p.status as payment_status, 
                         p.customer_payment_number, p.payment_reference, o.products_json 
                  FROM orders o 
                  LEFT JOIN payments p ON o.id = p.order_id 
                  ORDER BY o.created_at DESC LIMIT ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // GET OWNER NOTIFICATIONS METHOD
    public function getOwnerNotifications($limit = 10) {
        try {
            $query = "SELECT * FROM owner_notifications ORDER BY created_at DESC LIMIT ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Notifications error: " . $e->getMessage());
            return [];
        }
    }

    // CREATE OWNER NOTIFICATION METHOD
    public function createOwnerNotification($details) {
        try {
            $query = "INSERT INTO owner_notifications (details) VALUES (?)";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$details]);
        } catch (PDOException $e) {
            error_log("Create notification error: " . $e->getMessage());
            return false;
        }
    }

    // Generate unique order number
    private function generateOrderNumber() {
        return 'ORD' . date('YmdHis') . rand(100, 999);
    }
    
    // Generate payment code
    private function generatePaymentCode($method) {
        $prefix = strtoupper(substr($method, 0, 3));
        return $prefix . date('YmdHis') . rand(100, 999);
    }
    
    // Create new order - FIXED VERSION
    public function createOrder($data) {
        try {
            $order_number = $this->generateOrderNumber();
            
            // Check if it's single product or multiple products
            if(isset($data['products']) && is_array($data['products'])) {
                // Multiple products
                $products = $data['products'];
                $total_amount = 0;
                $total_quantity = 0;
                
                foreach($products as $product) {
                    $quantity = (int)$product['quantity'];
                    $price = (float)$product['price'];
                    $total_amount += $price * $quantity;
                    $total_quantity += $quantity;
                }
                
                $product_names = [];
                foreach($products as $product) {
                    $product_names[] = $product['name'];
                }
                $product_name = implode(' + ', $product_names) . ' (' . count($products) . ' items)';
                
            } else {
                // Single product
                $quantity = (int)$data['quantity'];
                $price = (float)$data['price'];
                $total_amount = $price * $quantity;
                $total_quantity = $quantity;
                $product_name = $data['product_name'];
                $products = [[
                    'name' => $data['product_name'],
                    'price' => $price,
                    'quantity' => $quantity
                ]];
            }
            
            $products_json = json_encode($products);
            
            // VALIDATION
            if ($total_quantity > 99) throw new Exception("Total quantity cannot exceed 99");
            if ($total_quantity < 1) throw new Exception("Quantity must be at least 1");
            if ($total_amount <= 0) throw new Exception("Invalid total amount");
            
            error_log("Creating order: $order_number, Amount: $total_amount, Products: " . $products_json);
            
            // INSERT ORDER with products_json - REMOVED payment_status column
            $query = "INSERT INTO orders (order_number, customer_name, customer_email, customer_phone, product_name, quantity, price, total_amount, products_json) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->conn->prepare($query);
            
            $result = $stmt->execute([
                $order_number,
                $data['customer_name'],
                $data['customer_email'] ?? '', 
                $data['customer_phone'] ?? '',
                $product_name,
                $total_quantity,
                $price ?? 0,
                $total_amount,
                $products_json
            ]);
            
            if($result) {
                $order_id = $this->conn->lastInsertId();
                
                // Verify order creation
                $verify_query = "SELECT id, order_number FROM orders WHERE id = ?";
                $verify_stmt = $this->conn->prepare($verify_query);
                $verify_stmt->execute([$order_id]);
                $verified_order = $verify_stmt->fetch(PDO::FETCH_ASSOC);
                
                if($verified_order) {
                    error_log("SUCCESS: Order created - ID: $order_id, Number: " . $verified_order['order_number']);
                    
                    return [
                        'order_id' => (int)$order_id,
                        'order_number' => $verified_order['order_number'],
                        'total_amount' => $total_amount
                    ];
                } else {
                    throw new Exception("Order creation verification failed");
                }
            } else {
                throw new Exception("Order insertion failed");
            }
        } catch(PDOException $e) {
            throw new Exception("Order creation failed: " . $e->getMessage());
        }
    }
    
    // Create payment with EXTRA verification - UPDATED FOR CASH PAYMENTS
    public function createPayment($order_id, $amount, $method, $customer_payment_number = null) {
        try {
            // VERIFY the order exists
            $verify_query = "SELECT id, order_number, total_amount FROM orders WHERE id = ?";
            $verify_stmt = $this->conn->prepare($verify_query);
            $verify_stmt->execute([$order_id]);
            $order = $verify_stmt->fetch(PDO::FETCH_ASSOC);
            
            if(!$order) {
                throw new Exception("Order ID $order_id does not exist in database");
            }
            
            $payment_code = $this->generatePaymentCode($method);
            
            // For cash payments, we don't need provider info
            if ($method !== 'cash') {
                $provider = $this->getAvailableProvider($method);
                if(!$provider) {
                    throw new Exception("No active payment provider found for $method");
                }
                $customer_number = $provider['account_number'];
                $account_name = $provider['account_name'];
            } else {
                // For cash payments, use default values
                $customer_number = 'CASH_PAYMENT';
                $account_name = 'CASH PAYMENT';
            }
            
            $query = "INSERT INTO payments (order_id, payment_code, payment_method, amount, customer_number, customer_payment_number, status) 
                     VALUES (?, ?, ?, ?, ?, ?, 'pending')";
            
            $stmt = $this->conn->prepare($query);
            
            $result = $stmt->execute([
                $order_id,
                $payment_code,
                $method,
                $amount,
                $customer_number,
                $customer_payment_number
            ]);
            
            if($result) {
                error_log("SUCCESS: Payment created - Code: $payment_code for Order: $order_id, Method: $method");
                
                // Send notification only for digital payments
                if ($method !== 'cash') {
                    $this->sendPaymentNotificationToOwner($payment_code, $amount, $customer_payment_number, $method);
                }
                
                return [
                    'payment_code' => $payment_code,
                    'customer_number' => $customer_number,
                    'account_name' => $account_name,
                    'customer_payment_number' => $customer_payment_number,
                    'payment_method' => $method
                ];
            } else {
                throw new Exception("Payment insertion failed");
            }
        } catch(PDOException $e) {
            throw new Exception("Payment creation failed: " . $e->getMessage());
        }
    }
    
    // Get available payment provider
    private function getAvailableProvider($method) {
        $query = "SELECT * FROM payment_providers WHERE name = ? AND is_active = TRUE ORDER BY RAND() LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$method]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Send notification to owner
    private function sendPaymentNotificationToOwner($payment_code, $amount, $customer_number, $method) {
        try {
            $message = " NEW PAYMENT REQUEST!\nPayment Code: $payment_code\nAmount: ₱" . number_format($amount, 2) . "\nFrom: $customer_number\nMethod: " . strtoupper($method) . "\nTime: " . date('Y-m-d H:i:s');
            
            // Simple logging - remove if causing issues
            error_log("NOTIFICATION: $message");
            
        } catch(Exception $e) {
            error_log("Notification failed: " . $e->getMessage());
        }
    }
    
    // Get payment details - UPDATED TO INCLUDE CUSTOMER_EMAIL AND PRODUCTS_JSON
    public function getPayment($payment_code) {
        try {
            $query = "SELECT p.*, o.order_number, o.customer_name, o.customer_email, o.product_name, o.total_amount as amount, o.products_json 
                      FROM payments p 
                      JOIN orders o ON p.order_id = o.id 
                      WHERE p.payment_code = :payment_code";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':payment_code', $payment_code);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Error getting payment: " . $e->getMessage());
            return false;
        }
    }
    
    // Update payment status - UPDATED FOR CASH PAYMENTS
    public function updatePaymentStatus($payment_code, $status, $reference = null) {
        try {
            $query = "UPDATE payments SET status = ?, payment_reference = ?";
            
            if($status == 'paid') {
                $query .= ", paid_at = NOW()";
            }
            
            $query .= " WHERE payment_code = ?";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([$status, $reference, $payment_code]);
            
            if($result && $status == 'paid') {
                $payment = $this->getPayment($payment_code);
                if($payment) {
                    $this->updateOrderStatus($payment['order_id'], 'PAID');
                }
            }
            
            return $result;
        } catch(PDOException $e) {
            throw new Exception("Status update failed: " . $e->getMessage());
        }
    }
    
    // Update order status - FIXED: using 'status' instead of 'payment_status'
    public function updateOrderStatus($order_id, $status) {
        $query = "UPDATE orders SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$status, $order_id]);
    }

    // Generate GCash QR code data
    public function generateGCashQRData($amount, $phone_number, $payment_code) {
        $qr_data = "GCASH_PAYMENT|" . $phone_number . "|" . $amount . "|" . $payment_code . "|" . time();
        return $qr_data;
    }
    
    // Generate QR code image URL using Google Charts API
    public function generateQRCode($data) {
        $size = '300x300';
        $encoded_data = urlencode($data);
        $qr_url = "https://chart.googleapis.com/chart?chs={$size}&cht=qr&chl={$encoded_data}&choe=UTF-8";
        return $qr_url;
    }
    
    // Generate dynamic QR code for payment
    public function generatePaymentQRCode($payment_code, $amount, $phone_number) {
        $qr_data = $this->generateGCashQRData($amount, $phone_number, $payment_code);
        return $this->generateQRCode($qr_data);
    }
    
    // Check if uploaded QR code exists
    public function getUploadedQRCode($method = 'gcash') {
        $qr_path = 'qrcodes/' . $method . '_qr.png';
        if(file_exists($qr_path)) {
            return $qr_path . '?' . filemtime($qr_path);
        }
        return null;
    }
    
    // Ensure default QR codes exist
    public function ensureDefaultQRCodes() {
        if(!is_dir("qrcodes")) {
            mkdir("qrcodes", 0755, true);
        }
        
        if(!file_exists("qrcodes/gcash_qr.png")) {
            $this->createDefaultQRCode("gcash", "096494305533");
        }
        
        if(!file_exists("qrcodes/maya_qr.png")) {
            $this->createDefaultQRCode("maya", "09181234567");
        }
    }
    
    // Create default QR code using online service
    private function createDefaultQRCode($method, $phone_number) {
        $qr_data = "{$method}_payment|{$phone_number}|Default_Amount|{$method}_DEFAULT|" . time();
        $qr_url = "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=" . urlencode($qr_data) . "&choe=UTF-8";
        
        $qr_image = file_get_contents($qr_url);
        if($qr_image) {
            file_put_contents("qrcodes/{$method}_qr.png", $qr_image);
            error_log("✅ Default {$method} QR code created");
            return true;
        }
        error_log("❌ Failed to create default {$method} QR code");
        return false;
    }
    
    // NEW METHOD: Process cash payment immediately
    public function processCashPayment($order_id, $amount) {
        try {
            // Create payment record for cash
            $payment = $this->createPayment($order_id, $amount, 'cash');
            
            if ($payment) {
                // Immediately mark cash payment as paid
                $reference = 'CASH-' . date('Ymd') . rand(100, 999);
                $this->updatePaymentStatus($payment['payment_code'], 'paid', $reference);
                
                return [
                    'payment_code' => $payment['payment_code'],
                    'reference' => $reference,
                    'status' => 'paid'
                ];
            }
            
            return false;
        } catch (Exception $e) {
            throw new Exception("Cash payment processing failed: " . $e->getMessage());
        }
    }
    
    // NEW METHOD: Get payment statistics by method
    public function getPaymentMethodStats($date = null) {
        try {
            $date_condition = "";
            $params = [];
            
            if ($date) {
                $date_condition = " WHERE DATE(p.created_at) = :date";
                $params[':date'] = $date;
            }
            
            $query = "SELECT 
                         payment_method,
                         COUNT(*) as total_payments,
                         SUM(amount) as total_amount,
                         SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as successful_payments,
                         SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_payments
                      FROM payments p 
                      $date_condition
                      GROUP BY payment_method
                      ORDER BY total_amount DESC";
            
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Payment method stats error: " . $e->getMessage());
            return [];
        }
    }
}
?>