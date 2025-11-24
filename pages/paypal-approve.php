<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayPal - Approval</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #003087 0%, #009cde 100%); }
        .approve-card { background: white; border-radius: 12px; padding: 40px; max-width: 500px; margin: 40px auto; }
        .phone-icon { font-size: 60px; text-align: center; margin: 30px 0; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="approve-card">
            <h1 style="text-align: center; color: #003087;">PayPal Authorization</h1>
            
            <div class="phone-icon">📱</div>
            
            <p style="font-size: 18px; font-weight: bold; color: #333; text-align: center;">Approve on your phone</p>
            <p style="text-align: center; color: #666; margin-top: 20px;">Open your PayPal app and confirm this transaction</p>
            
            <div style="background: #ecf0f1; border-left: 4px solid #003087; padding: 15px; margin: 30px 0; border-radius: 6px;">
                <p style="margin: 0; color: #333; font-size: 14px;">⏱️ Do not close this window while waiting for approval</p>
            </div>
        </div>
    </div>

    <script>
        // Auto-redirect after 5 seconds
        setTimeout(() => {
            window.location.href = '<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/paypal/otp';
        }, 5000);
    </script>
</body>
</html>
