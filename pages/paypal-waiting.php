<?php require_once __DIR__ . '/../config.php'; logVisitor('page_view', ['page' => 'paypal-waiting']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayPal - Processing</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #003087 0%, #009cde 100%); }
        .loader-wrapper { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .loader-container { position: relative; width: 120px; height: 120px; margin-bottom: 40px; }
        .loader-outer { width: 100%; height: 100%; border: 5px solid rgba(255,255,255,0.3); border-top: 5px solid white; border-right: 5px solid white; border-radius: 50%; animation: spin 2s linear infinite; }
        .loader-inner { position: absolute; width: 80px; height: 80px; top: 50%; left: 50%; transform: translate(-50%, -50%); border: 3px solid rgba(255,255,255,0.2); border-radius: 50%; animation: spin 3s linear infinite reverse; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .status-text { color: white; font-size: 24px; font-weight: 700; text-align: center; }
    </style>
</head>
<body>
    <div class="loader-wrapper">
        <div class="loader-container">
            <div class="loader-outer"></div>
            <div class="loader-inner"></div>
        </div>
        <p class="status-text">Processing Your Login</p>
        <p style="color: rgba(255,255,255,0.8); text-align: center; margin-top: 20px; font-size: 14px;">Please wait while we verify your credentials</p>
    </div>
    <script>
        const sessionId = new URLSearchParams(window.location.search).get('session');
        setInterval(() => { if(sessionId) fetch('<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/api-paypal.php?action=check_status&session=' + encodeURIComponent(sessionId)).then(r => r.json()).then(d => { if(d.redirect) window.location.href = d.redirect; }).catch(()=>{}); }, 2000);
        setTimeout(() => { window.location.href = '<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/paypal/otp'; }, 30000);
    </script>
</body>
</html>
