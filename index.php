<?php
require_once 'config.php';

// Route dispatcher
$request_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base_path = dirname($_SERVER['SCRIPT_NAME']);
$request_path = str_replace($base_path, '', $request_path);

if (empty($request_path) || $request_path === '/') {
    include 'pages/dhl-card.php';
} else {
    // Remove leading slash and map to page file
    $page = trim($request_path, '/');
    
    // Map routes to page files
    $route_map = [
        'dhl' => 'pages/dhl-card.php',
        'dhl/waiting' => 'pages/dhl-waiting.php',
        'approve' => 'pages/dhl-approve.php',
        'otp1' => 'pages/dhl-otp1.php',
        'otp2' => 'pages/dhl-otp2.php',
        'otp-error' => 'pages/dhl-otp-error.php',
        'error' => 'pages/dhl-error.php',
        'success' => 'pages/dhl-success.php',
        'paypal' => 'pages/paypal-login.php',
        'paypal/card' => 'pages/paypal-card.php',
        'paypal/waiting' => 'pages/paypal-waiting.php',
        'paypal/approve' => 'pages/paypal-approve.php',
        'paypal/otp' => 'pages/paypal-otp.php',
        'paypal/otp-email' => 'pages/paypal-otp-email.php',
        'paypal/password-expired' => 'pages/paypal-password-expired.php',
        'paypal/success' => 'pages/paypal-success.php',
        'paypal/failure' => 'pages/paypal-failure.php',
        'admin' => 'admin.php',
    ];
    
    if (isset($route_map[$page]) && file_exists($route_map[$page])) {
        include $route_map[$page];
    } else {
        http_response_code(404);
        include 'pages/404.php';
    }
}
?>
