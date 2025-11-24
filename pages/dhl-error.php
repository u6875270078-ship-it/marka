<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DHL - Payment Failed</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); }
        .error-card { background: white; border-left: 6px solid #dc2626; }
        .error-card h1 { color: #dc2626; }
        .btn-retry { background-color: #dc2626; color: white; }
        .btn-retry:hover { background-color: #991b1b; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div style="text-align: center; color: white;">
                <h1>❌ Payment Failed</h1>
            </div>
        </header>

        <main>
            <div class="card error-card">
                <h2>Paiement Échoué</h2>
                <p class="subtitle">Unfortunately, your payment could not be processed</p>
                
                <div style="background: #fee2e2; border-left: 4px solid #dc2626; padding: 15px; margin: 20px 0; border-radius: 6px;">
                    <h4 style="margin-top: 0; color: #991b1b;">Possible reasons:</h4>
                    <ul style="margin: 10px 0; padding-left: 20px; color: #7f1d1d;">
                        <li>Insufficient funds</li>
                        <li>Card expired or blocked</li>
                        <li>Invalid card details</li>
                        <li>Transaction declined by bank</li>
                        <li>Network error - please try again</li>
                    </ul>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <a href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/" class="btn btn-primary btn-retry" style="flex: 1; text-align: center;">Try Again</a>
                    <a href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/paypal" class="btn btn-secondary" style="flex: 1; text-align: center; background-color: #666; color: white; text-decoration: none;">Use PayPal</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
