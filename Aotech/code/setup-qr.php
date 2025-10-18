<?php
// Quick setup for QR codes
echo "<h1>🔧 Setting up QR Codes...</h1>";

// Create directory
if(!is_dir("qrcodes")) {
    mkdir("qrcodes", 0755, true);
    echo "✅ Created qrcodes directory<br>";
} else {
    echo "✅ qrcodes directory exists<br>";
}

// Download default GCash QR code
$gcash_qr_url = "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=" . 
    urlencode("GCASH_PAYMENT|096494305533|Sample_Amount|GCASH_CODE|" . time()) . 
    "&choe=UTF-8";

$gcash_qr = file_get_contents($gcash_qr_url);
if($gcash_qr) {
    file_put_contents("qrcodes/gcash_qr.png", $gcash_qr);
    echo "✅ Default GCash QR code created<br>";
} else {
    echo "❌ Failed to create GCash QR code<br>";
}

// Download default Maya QR code  
$maya_qr_url = "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=" . 
    urlencode("MAYA_PAYMENT|09181234567|Sample_Amount|MAYA_CODE|" . time()) . 
    "&choe=UTF-8";

$maya_qr = file_get_contents($maya_qr_url);
if($maya_qr) {
    file_put_contents("qrcodes/maya_qr.png", $maya_qr);
    echo "✅ Default Maya QR code created<br>";
} else {
    echo "❌ Failed to create Maya QR code<br>";
}

echo "<h2>🎉 Setup Complete!</h2>";
echo "<p>Your QR codes are ready to use.</p>";
echo "<a href='process-payment.php' style='display: inline-block; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; margin: 10px;'>Test Payment Page</a>";
echo "<a href='upload-qr.php' style='display: inline-block; padding: 10px 20px; background: #27ae60; color: white; text-decoration: none; border-radius: 5px; margin: 10px;'>Manage QR Codes</a>";
?>