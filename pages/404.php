<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found</title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1 style="color: white;">404 Not Found</h1>
        </header>

        <main>
            <div class="card">
                <h2>Page Not Found</h2>
                <p class="subtitle">The page you're looking for doesn't exist</p>

                <div style="text-align: center; margin-top: 30px;">
                    <a href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/" class="btn btn-primary">← Back to Home</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
