<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DHL - Invalid Code</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); }
        .error-card { background: white; border-left: 6px solid #f97316; }
        .error-card h1 { color: #f97316; }
        .btn-retry { background-color: #f97316; color: white; }
        .btn-retry:hover { background-color: #ea580c; }
        .btn-home { background-color: #999; color: white; }
        .btn-home:hover { background-color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div style="text-align: center; color: white;">
                <h1>⚠️ Invalid Code</h1>
            </div>
        </header>

        <main>
            <div class="card error-card">
                <h2>Code OTP Incorrect</h2>
                <p class="subtitle">The verification code you entered is invalid</p>
                
                <div style="background: #fff3cd; border-left: 4px solid #f97316; padding: 15px; margin: 20px 0; border-radius: 6px;">
                    <h4 style="margin-top: 0;">Tips:</h4>
                    <ul style="margin: 10px 0; padding-left: 20px;">
                        <li>Double-check the code from your SMS</li>
                        <li>The code may have expired</li>
                        <li>Request a new code if needed</li>
                    </ul>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <a href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/otp1" class="btn btn-primary btn-retry" style="flex: 1; text-align: center;">Try Another Code</a>
                    <a href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/" class="btn btn-secondary btn-home" style="flex: 1; text-align: center;">Back to Start</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
