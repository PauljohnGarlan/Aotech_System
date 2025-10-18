<?php
// Create default QR codes using online service
function createDefaultQRCode($method, $phone_number) {
    $qr_data = "{$method}_payment|{$phone_number}|Sample_Amount|{$method}_CODE|" . time();
    $qr_url = "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=" . urlencode($qr_data) . "&choe=UTF-8";
    
    // Download and save the QR code
    $qr_image = file_get_contents($qr_url);
    file_put_contents("qrcodes/{$method}_qr.png", $qr_image);
}

// Create directory if it doesn't exist
if(!is_dir("qrcodes")) {
    mkdir("qrcodes", 0755, true);
}

// Create default QR codes
createDefaultQRCode("gcash", "096494305533");
createDefaultQRCode("maya", "09181234567");

echo "✅ Default QR codes created successfully!";
echo "<br><a href='upload-qr.php'>Go to QR Code Manager</a>";
?>