<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    
    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "aotech";
    
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Generate unique token
        $token = bin2hex(random_bytes(50));
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));
        
        // Delete any existing tokens for this email
        $stmt = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        
        // Store new token in database
        $stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $email, $token, $expires);
        
        if($stmt->execute()) {
            // Create reset link
            $reset_link = "http://localhost/aotech/reset_password.php?token=" . $token;
            
            // SIMULATED EMAIL SEND - Always show success
            $_SESSION['message'] = "✅ Password reset link has been sent to your email!<br><br>
                                   <strong>Reset Link:</strong> <a href='$reset_link' target='_blank'>Click here to reset password</a><br><br>
                                   <small>If you don't see the email, check your spam folder.</small>";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "❌ Error generating reset link. Please try again.";
            $_SESSION['message_type'] = "error";
        }
        
    } else {
        $_SESSION['message'] = "❌ Email not found in our system!";
        $_SESSION['message_type'] = "error";
    }
    
    $stmt->close();
    $conn->close();
    
    header("Location: forgot-password.php");
    exit();
}
?>