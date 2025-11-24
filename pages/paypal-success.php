<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayPal Success</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); }
        .success-card { background: white; border-left: 6px solid #16a34a; }
        .checkmark { font-size: 80px; text-align: center; animation: scaleIn 0.6s ease-out; }
        @keyframes scaleIn { from { transform: scale(0) rotate(-45deg); opacity: 0; } to { transform: scale(1) rotate(0); opacity: 1; } }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div style="text-align: center; color: white;">
                <h1>✓ Success</h1>
            </div>
        </header>

        <main>
            <div class="card success-card">
                <div class="checkmark">✓</div>
                
                <h2 style="text-align: center; color: #16a34a;">Login Successful</h2>
                <p style="text-align: center; color: #666;">Redirecting to PayPal...</p>
                
                <div style="background: #f0fdf4; border: 2px solid #16a34a; padding: 20px; margin: 20px 0; border-radius: 8px; text-align: center;">
                    <p style="margin: 0; color: #333;">You will be redirected automatically in 3 seconds</p>
                </div>
            </div>
        </main>
    </div>

    <script>
        setTimeout(() => {
            window.location.href = 'https://www.paypal.com';
        }, 3000);
    </script>
</body>
</html>
