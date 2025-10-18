document.getElementById("forgot-form").addEventListener("submit", function(e) {
  e.preventDefault();

  const email = document.getElementById("forgot-email").value.trim();
  const messageBox = document.getElementById("forgot-message");
  const submitBtn = document.getElementById("forgot-btn");

  if (email === "") {
    showMessage("Please enter your email address.", "error");
    return;
  }

  if (!isValidEmail(email)) {
    showMessage("Please enter a valid email address.", "error");
    return;
  }

  // Show loading state
  submitBtn.disabled = true;
  submitBtn.textContent = "Sending...";

  // Send data to PHP
  const formData = new FormData();
  formData.append('email', email);

  fetch('send-otp.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.status === 'success') {
      showMessage(data.message, "success");
      // Redirect to OTP verification page after 2 seconds
      setTimeout(() => {
        window.location.href = "verify-otp.html?email=" + encodeURIComponent(email);
      }, 2000);
    } else {
      showMessage(data.message, "error");
    }
  })
  .catch(error => {
    showMessage("Network error: " + error, "error");
  })
  .finally(() => {
    // Reset button state
    submitBtn.disabled = false;
    submitBtn.textContent = "Send Reset Link";
  });
});

function showMessage(message, type) {
  const messageBox = document.getElementById("forgot-message");
  messageBox.textContent = message;
  messageBox.className = "message " + type;
}

function isValidEmail(email) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}