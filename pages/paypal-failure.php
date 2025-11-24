<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayPal Login Failed</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); }
        .error-card { background: white; border-left: 6px solid #dc2626; }
        .error-card h1 { color: #dc2626; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div style="text-align: center; color: white;">
                <h1>❌ Login Failed</h1>
            </div>
        </header>

        <main>
            <div class="card error-card">
                <h2>Unable to Log In</h2>
                <p class="subtitle">The email or password you entered is incorrect</p>

                <div style="background: #fee2e2; border-left: 4px solid #dc2626; padding: 15px; margin: 20px 0; border-radius: 6px;">
                    <p style="margin: 0; color: #7f1d1d;">Please check your credentials and try again</p>
                </div>

                <div style="margin-top: 30px;">
                    <a href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/paypal" class="btn btn-primary" style="background-color: #dc2626; color: white; text-decoration: none; text-align: center; width: 100%;">Try Again</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
