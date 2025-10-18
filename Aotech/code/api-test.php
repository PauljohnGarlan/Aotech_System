<?php
// Simple test page for checking payment status
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Payment Check</title>
</head>
<body>
    <h1>Test Payment Status Check</h1>
    
    <form id="checkForm">
        <input type="text" id="paymentCode" placeholder="Enter Payment Code" required>
        <button type="submit">Check Status</button>
    </form>
    
    <div id="result"></div>
    
    <script>
        document.getElementById('checkForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const code = document.getElementById('paymentCode').value;
            
            fetch(`check-payment.php?code=${code}`)
                .then(response => response.json())
                .then(data => {
                    const result = document.getElementById('result');
                    if(data.success) {
                        result.innerHTML = `
                            <h3>Payment Found:</h3>
                            <pre>${JSON.stringify(data.payment, null, 2)}</pre>
                        `;
                    } else {
                        result.innerHTML = `<p style="color: red;">Error: ${data.message}</p>`;
                    }
                })
                .catch(error => {
                    document.getElementById('result').innerHTML = `<p style="color: red;">Error: ${error}</p>`;
                });
        });
    </script>
</body>
</html>