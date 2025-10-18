<?php
session_start();
// Simple admin check - you can improve this later
if(!isset($_SESSION['admin'])) {
    // For demo, you can remove this check or create a simple login
    // header("Location: login.php");
    // exit;
}

$message = '';

// Create qrcodes directory if it doesn't exist
if(!is_dir("qrcodes")) {
    mkdir("qrcodes", 0755, true);
}

// Create default GCash QR code if it doesn't exist
$default_gcash_qr = "qrcodes/gcash_qr.png";
if(!file_exists($default_gcash_qr)) {
    $this->createDefaultGCashQRCode();
}

if($_FILES && isset($_FILES['qr_image']) && isset($_POST['payment_method'])) {
    $payment_method = $_POST['payment_method'];
    $target_dir = "qrcodes/";
    
    if(!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    $target_file = $target_dir . $payment_method . "_qr.png";
    
    // Check if image file is actual image
    $check = getimagesize($_FILES["qr_image"]["tmp_name"]);
    if($check !== false) {
        if(move_uploaded_file($_FILES["qr_image"]["tmp_name"], $target_file)) {
            $message = "<div style='color: green; padding: 10px; background: #d4edda;'>✅ QR Code for " . strtoupper($payment_method) . " updated successfully!</div>";
        } else {
            $message = "<div style='color: red; padding: 10px; background: #f8d7da;'>❌ Error uploading QR code.</div>";
        }
    } else {
        $message = "<div style='color: red; padding: 10px; background: #f8d7da;'>❌ File is not an image.</div>";
    }
}

// Function to create default GCash QR code
function createDefaultGCashQRCode() {
    // Create a simple GCash-style QR code image using PHP GD
    $width = 300;
    $height = 300;
    
    // Create image
    $image = imagecreate($width, $height);
    
    // Colors
    $white = imagecolorallocate($image, 255, 255, 255);
    $blue = imagecolorallocate($image, 0, 123, 255);
    $dark_blue = imagecolorallocate($image, 0, 86, 179);
    
    // Fill background
    imagefill($image, 0, 0, $white);
    
    // Draw GCash logo area (blue rectangle at top)
    imagefilledrectangle($image, 0, 0, $width, 60, $blue);
    
    // Draw QR code pattern (simplified)
    for($i = 0; $i < 100; $i++) {
        $x = rand(20, $width - 20);
        $y = rand(80, $height - 20);
        $size = rand(5, 15);
        imagefilledrectangle($image, $x, $y, $x + $size, $y + $size, $dark_blue);
    }
    
    // Add text
    $text_color = imagecolorallocate($image, 0, 0, 0);
    imagestring($image, 5, 100, 20, "GCASH", $white);
    imagestring($image, 3, 80, 260, "Scan to Pay", $text_color);
    
    // Save image
    imagepng($image, "qrcodes/gcash_qr.png");
    imagedestroy($image);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload QR Codes</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .upload-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        .qr-options {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        .qr-option {
            flex: 1;
            padding: 20px;
            border: 2px solid #ddd;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .qr-option:hover {
            border-color: #3498db;
            background: #f8f9fa;
        }
        .qr-option.selected {
            border-color: #3498db;
            background: #e3f2fd;
        }
        .qr-option input {
            display: none;
        }
        .qr-icon {
            font-size: 2em;
            margin-bottom: 10px;
        }
        .upload-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .current-qr {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        .qr-previews {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .qr-preview {
            text-align: center;
            padding: 15px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .qr-preview img {
            width: 200px;
            height: 200px;
            border: 2px solid #ddd;
            border-radius: 8px;
        }
        .default-info {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid #ffc107;
        }
    </style>
</head>
<body>
    <div class="upload-container">
        <h1>📱 Upload QR Codes</h1>
        
        <?php echo $message; ?>
        
        <div class="default-info">
            <h3>ℹ️ Default QR Codes</h3>
            <p>System will automatically generate default QR codes if none are uploaded. You can replace them with your actual QR codes.</p>
        </div>
        
        <div class="qr-options">
            <div class="qr-option" onclick="selectMethod('gcash')">
                <div class="qr-icon">📱</div>
                <h3>GCash QR Code</h3>
                <p>Upload QR code for GCash payments</p>
                <input type="radio" name="payment_method" value="gcash" id="gcash">
            </div>
            
            <div class="qr-option" onclick="selectMethod('maya')">
                <div class="qr-icon">💜</div>
                <h3>Maya QR Code</h3>
                <p>Upload QR code for Maya payments</p>
                <input type="radio" name="payment_method" value="maya" id="maya">
            </div>
        </div>
        
        <form method="POST" enctype="multipart/form-data" class="upload-form" id="uploadForm">
            <input type="hidden" name="payment_method" id="selectedMethod" required>
            
            <div class="form-group">
                <label>Select QR Code Image</label>
                <input type="file" name="qr_image" accept="image/png,image/jpeg,image/jpg" required>
                <small>Recommended: 300x300 PNG image with white background</small>
            </div>
            
            <button type="submit" class="btn-primary" id="uploadBtn" disabled>Upload QR Code</button>
        </form>
        
        <div class="current-qr">
            <h2>Current QR Codes</h2>
            <div class="qr-previews">
                <?php
                $methods = ['gcash', 'maya'];
                foreach($methods as $method):
                    $qr_file = "qrcodes/" . $method . "_qr.png";
                    $has_custom_qr = file_exists($qr_file);
                ?>
                <div class="qr-preview">
                    <h3><?php echo strtoupper($method); ?> QR Code</h3>
                    <?php if($has_custom_qr): ?>
                        <img src="<?php echo $qr_file . '?' . filemtime($qr_file); ?>" alt="<?php echo $method; ?> QR Code">
                        <p>✅ Custom QR Code uploaded</p>
                    <?php else: ?>
                        <!-- Generate default QR code on the fly -->
                        <?php
                        $default_qr_url = "https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=" . 
                            urlencode("{$method}_payment|096494305533|Sample_Amount|{$method}_CODE|" . time()) . 
                            "&choe=UTF-8";
                        ?>
                        <img src="<?php echo $default_qr_url; ?>" alt="Default <?php echo $method; ?> QR Code">
                        <p>🔄 Default QR Code (Replace with yours)</p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="dashboard.php" class="btn-secondary">📊 Back to Dashboard</a>
            <a href="process-payment.php" class="btn-secondary">💰 Test Payment Page</a>
            <a href="index.php" class="btn-secondary">🛒 New Order</a>
        </div>
    </div>

    <script>
        let selectedMethod = '';
        
        function selectMethod(method) {
            selectedMethod = method;
            
            // Update UI
            document.querySelectorAll('.qr-option').forEach(option => {
                option.classList.remove('selected');
            });
            event.currentTarget.classList.add('selected');
            
            // Update form
            document.getElementById('selectedMethod').value = method;
            document.getElementById('uploadBtn').disabled = false;
            document.getElementById('uploadBtn').textContent = `Upload ${method.toUpperCase()} QR Code`;
        }
        
        // Auto-select first method
        document.addEventListener('DOMContentLoaded', function() {
            selectMethod('gcash');
        });
    </script>
</body>
</html>