<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password - JIE JAI COH</title>
  <link rel="stylesheet" href="forgot-password.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <div class="graphic-side">
      <h1>Jie Jai Coh</h1>
      <div class="burger-icon"><i class="fas fa-hamburger"></i></div>
      <p>Reset your password to continue enjoying your favorite meals.</p>
    </div>

    <div class="form-side">
      <form id="forgot-form" class="form active" action="send_reset_link.php" method="POST">
        <h2>Forgot Password</h2>
        
        <?php if(isset($_SESSION['message'])): ?>
          <div class="message <?php echo $_SESSION['message_type']; ?>">
            <?php 
            echo $_SESSION['message'];
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
            ?>
          </div>
        <?php endif; ?>

        <div class="input-group">
          <label for="forgot-email"><i class="fas fa-envelope"></i> Enter your Email</label>
          <input type="email" id="forgot-email" name="email" placeholder="your@email.com" required>
        </div>

        <button type="submit" class="btn" id="forgot-btn">Send Reset Link</button>

        <div class="back-link">
          <a href="login.php"><i class="fas fa-arrow-left"></i> Back to Login</a>
        </div>
      </form>
    </div>
  </div>

  <script src="forgot-password.js"></script>
</body>
</html>