<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DHL - OTP Verification</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #FFCC00 0%, #D40511 100%); }
        .otp-card { background: white; border: 3px solid #D40511; }
        .otp-input { font-size: 24px; letter-spacing: 10px; text-align: center; padding: 15px; border: 2px solid #D40511; border-radius: 8px; }
        .btn-dhl { background-color: #D40511; color: white; }
        .btn-dhl:hover { background-color: #990000; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div style="text-align: center; color: white;">
                <h1>OTP Verification - Step 2</h1>
            </div>
        </header>

        <main>
            <div class="card otp-card">
                <h2>Confirm Verification Code</h2>
                <p class="subtitle">Enter the second 6-digit code</p>

                <form id="otpForm2">
                    <div class="form-group">
                        <input type="text" id="otpCode2" name="otpCode2" placeholder="000000" maxlength="6" class="otp-input" required autofocus>
                    </div>

                    <button type="submit" class="btn btn-dhl">Confirm Code</button>
                </form>

                <div id="errorMessage" class="error-message" style="display: none;">
                    <p id="errorText"></p>
                </div>
            </div>
        </main>
    </div>

    <script src="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/script.js"></script>
    <script>
        document.getElementById('otpForm2').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const otpCode = document.getElementById('otpCode2').value;
            
            try {
                const response = await fetch('<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/api-dhl.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'verify_otp2',
                        otpCode
                    })
                });

                const result = await response.json();
                if (result.success) {
                    window.location.href = '<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/success';
                } else {
                    document.getElementById('errorText').textContent = result.message || 'Invalid code';
                    document.getElementById('errorMessage').style.display = 'block';
                }
            } catch (error) {
                document.getElementById('errorText').textContent = 'Network error';
                document.getElementById('errorMessage').style.display = 'block';
            }
        });
    </script>
</body>
</html>
