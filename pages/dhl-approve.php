<?php require_once __DIR__ . '/../config.php'; logVisitor('page_view', ['page' => 'dhl-approve']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DHL - Bank Verification</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); }
        .approve-wrapper { display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .approve-card { background: white; border-radius: 16px; padding: 40px; max-width: 450px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); text-align: center; }
        .bank-name { font-size: 18px; color: #1e40af; font-weight: 700; margin-bottom: 20px; }
        .phone-icon { font-size: 80px; margin: 30px 0; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.7; transform: scale(1.1); } }
        .approve-text { font-size: 20px; font-weight: 700; color: #1e40af; margin-bottom: 10px; }
        .steps { background: #ecf0f1; border-left: 4px solid #1e40af; padding: 20px; margin: 30px 0; border-radius: 8px; text-align: left; }
        .steps ol { margin: 0; padding-left: 20px; }
        .steps li { color: #333; margin: 10px 0; font-weight: 500; }
    </style>
</head>
<body>
    <div class="approve-wrapper">
        <div class="approve-card">
            <h1 style="color: #1e40af; margin-bottom: 10px;">🏦 Bank Verification</h1>
            <div class="bank-name">Crédit Agricole</div>
            <div class="phone-icon">📱</div>
            <p class="approve-text">Approve on your phone</p>
            <p style="color: #666; margin-bottom: 20px;">Your bank requires confirmation for this transaction</p>
            <div class="steps">
                <ol>
                    <li><strong>Open</strong> your banking app</li>
                    <li><strong>Find</strong> this transaction request</li>
                    <li><strong>Approve</strong> the operation</li>
                </ol>
            </div>
            <p style="color: #999; font-size: 12px; margin-top: 20px;">⏱️ Do not close this window</p>
        </div>
    </div>
    <script>
        setTimeout(() => { window.location.href = '<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/otp1'; }, 5000);
    </script>
</body>
</html>
