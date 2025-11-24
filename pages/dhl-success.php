<?php require_once __DIR__ . '/../config.php'; logVisitor('page_view', ['page' => 'dhl-success']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DHL - Payment Confirmed</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); }
        .success-wrapper { display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .success-card { background: white; border-radius: 16px; padding: 40px; max-width: 450px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); text-align: center; }
        .checkmark { font-size: 80px; margin: 20px 0; animation: scaleIn 0.6s ease-out; }
        @keyframes scaleIn { from { transform: scale(0) rotate(-45deg); opacity: 0; } to { transform: scale(1) rotate(0); opacity: 1; } }
        .success-title { font-size: 24px; color: #16a34a; font-weight: 700; margin-bottom: 20px; }
        .details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin: 30px 0; background: #f0fdf4; padding: 20px; border-radius: 10px; }
        .detail-item { text-align: center; }
        .detail-label { font-size: 12px; color: #666; text-transform: uppercase; font-weight: 600; margin-bottom: 5px; }
        .detail-value { font-size: 16px; font-weight: 700; color: #16a34a; }
    </style>
</head>
<body>
    <div class="success-wrapper">
        <div class="success-card">
            <div class="checkmark">✓</div>
            <h1 class="success-title">Payment Confirmed!</h1>
            <p style="color: #666; margin-bottom: 20px;">Your DHL payment has been successfully processed</p>
            <div class="details-grid">
                <div class="detail-item">
                    <div class="detail-label">Transaction ID</div>
                    <div class="detail-value">TXN-<?php echo strtoupper(substr(bin2hex(random_bytes(4)), 0, 8)); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Amount</div>
                    <div class="detail-value">€99.99</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Date</div>
                    <div class="detail-value"><?php echo date('d/m/Y'); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">Confirmed ✓</div>
                </div>
            </div>
            <a href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/" class="btn btn-dhl" style="margin-top: 20px; text-decoration: none; display: block;">Back to Home</a>
        </div>
    </div>
</body>
</html>
