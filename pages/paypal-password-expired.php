<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayPal Password Expired</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
    <style>
        body { background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); }
        .expired-card { background: white; border-left: 6px solid #f97316; }
        .expired-card h1 { color: #f97316; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div style="text-align: center; color: white;">
                <h1>Password Update Required</h1>
            </div>
        </header>

        <main>
            <div class="card expired-card">
                <h2>Your Password Has Expired</h2>
                <p class="subtitle">For security reasons, you need to update your password</p>

                <form id="resetPasswordForm">
                    <div class="form-group">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword" name="newPassword" required>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" id="confirmPassword" name="confirmPassword" required>
                    </div>

                    <button type="submit" class="btn btn-primary" style="background-color: #f97316;">Update Password</button>
                </form>
            </div>
        </main>
    </div>

    <script src="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/script.js"></script>
</body>
</html>
