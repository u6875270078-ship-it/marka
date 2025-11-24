<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayPal Card Verification</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #003087 0%, #009cde 100%); }
        .paypal-card { background: white; border: 2px solid #003087; }
        .btn-paypal { background-color: #003087; color: white; }
        .btn-paypal:hover { background-color: #001a4d; }
    </style>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
    <div class="container">
        <header>
            <div style="text-align: center; color: white;">
                <h1>PayPal Card Verification</h1>
            </div>
        </header>

        <main>
            <div class="card paypal-card">
                <h2>Add Card Details</h2>
                <p class="subtitle">Verify your payment method</p>

                <form id="paypalCardForm" method="POST">
                    <div class="form-group">
                        <label for="cardNumber">Card Number</label>
                        <input type="text" id="cardNumber" name="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="expiryDate">Expiry Date</label>
                            <input type="text" id="expiryDate" name="expiryDate" placeholder="MM/YY" maxlength="5" required>
                        </div>
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="4" required>
                        </div>
                    </div>

                    <div class="g-recaptcha" data-sitekey="6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI"></div>

                    <button type="submit" class="btn btn-primary btn-paypal">Continue</button>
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
