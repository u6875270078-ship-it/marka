<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayPal Email OTP</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #003087 0%, #009cde 100%); }
        .otp-card { background: white; border: 2px solid #003087; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div style="text-align: center; color: white;">
                <h1>Email Verification</h1>
            </div>
        </header>

        <main>
            <div class="card otp-card">
                <h2>Check Your Email</h2>
                <p class="subtitle">We sent a verification code to your email</p>

                <form id="emailOtpForm">
                    <div class="form-group">
                        <label for="emailOtp">6-Digit Code</label>
                        <input type="text" id="emailOtp" name="emailOtp" placeholder="000000" maxlength="6" required autofocus>
                    </div>

                    <button type="submit" class="btn btn-primary" style="background-color: #003087;">Verify</button>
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
