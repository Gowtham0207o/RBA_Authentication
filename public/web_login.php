<?php
require_once __DIR__ . '/../load.php';

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$redirect = $_POST['redirect_to'] ?? '/';

$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

Logger::info("WEB_LOGIN hit | email={$email} | ip={$ip}");

if (!$email || !$password) {
    Logger::warning("WEB_LOGIN missing fields | email={$email} | ip={$ip}");
    header('Location: ' . $redirect . '?error=missing');
    exit;
}

if (!AuthService::login($email, $password)) {
    Logger::warning("WEB_LOGIN auth failed | email={$email} | ip={$ip}");
    header('Location: ' . $redirect . '?error=invalid');
    exit;
}

Logger::info("WEB_LOGIN success | email={$email} | ip={$ip} | redirect = {$redirect}");

header('Location: ' . $redirect);
exit;
