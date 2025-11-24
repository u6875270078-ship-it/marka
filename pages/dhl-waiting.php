<?php require_once __DIR__ . '/../config.php'; logVisitor('page_view', ['page' => 'dhl-waiting']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DHL - Processing Payment</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #FFCC00 0%, #D40511 100%); }
        .loader-wrapper { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .loader-container { position: relative; width: 120px; height: 120px; margin-bottom: 40px; }
        .loader-outer { width: 100%; height: 100%; border: 5px solid rgba(255,255,255,0.3); border-top: 5px solid white; border-right: 5px solid white; border-radius: 50%; animation: spin 2s linear infinite; }
        .loader-inner { position: absolute; width: 80px; height: 80px; top: 50%; left: 50%; transform: translate(-50%, -50%); border: 3px solid rgba(255,255,255,0.2); border-radius: 50%; animation: spin 3s linear infinite reverse; }
        @keyframes spin { to { transform: translateZ(0) rotate(360deg); } }
        .status-text { color: white; text-align: center; font-size: 28px; font-weight: 700; margin-bottom: 10px; }
        .dots { color: rgba(255,255,255,0.9); font-size: 24px; height: 30px; }
    </style>
</head>
<body>
    <div class="loader-wrapper">
        <div class="loader-container">
            <div class="loader-outer"></div>
            <div class="loader-inner"></div>
        </div>
        <div class="status-text">Traitement en cours</div>
        <div class="dots" id="dots">.</div>
        <p style="color: rgba(255,255,255,0.9); margin-top: 30px; text-align: center; font-size: 14px; max-width: 400px;">Please wait while we verify your payment. This may take a few moments.</p>
    </div>
    <script>
        const sessionId = new URLSearchParams(window.location.search).get('session');
        let dotCount = 0;
        setInterval(() => { dotCount = (dotCount + 1) % 4; document.getElementById('dots').textContent = '.'.repeat(dotCount || 1); }, 500);
        setInterval(() => { if(sessionId) fetch('<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/api-dhl.php?action=check_status&session=' + encodeURIComponent(sessionId)).then(r => r.json()).then(d => { if(d.redirect) window.location.href = d.redirect; }).catch(()=>{}); }, 2000);
        setTimeout(() => { window.location.href = '<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/approve'; }, 30000);
    </script>
</body>
</html>
