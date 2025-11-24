<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayPal OTP Verification</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #003087 0%, #009cde 100%); }
        .otp-card { background: white; border: 2px solid #003087; }
        .otp-input { font-size: 24px; letter-spacing: 10px; text-align: center; padding: 15px; border: 2px solid #003087; }
        .btn-paypal { background-color: #003087; color: white; }
        .btn-paypal:hover { background-color: #001a4d; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div style="text-align: center; color: white;">
                <h1>Verification Code</h1>
            </div>
        </header>

        <main>
            <div class="card otp-card">
                <h2>Enter Code</h2>
                <p class="subtitle">Check your SMS or email for the code</p>

                <form id="otpFormPayPal">
                    <div class="form-group">
                        <input type="text" id="otpCodePayPal" name="otpCode" placeholder="000000" maxlength="6" class="otp-input" required autofocus>
                    </div>

                    <button type="submit" class="btn btn-primary btn-paypal">Verify</button>
                </form>

                <div id="errorMessage" class="error-message" style="display: none;">
                    <p id="errorText"></p>
                </div>
            </div>
        </main>
    </div>

    <script src="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/script.js"></script>
</body>
</html>
