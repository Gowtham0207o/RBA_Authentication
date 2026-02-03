<?php
require_once __DIR__ . '/../load.php';

$error = null;

/**
 * Determine where to redirect after login
 * Priority:
 * 1. POST redirect_to
 * 2. GET redirect_to
 * 3. Session stored redirect
 * 4. Safe default
 */
function getRedirectTarget(): string
{
    if (!empty($_POST['redirect_to'])) {
        return $_POST['redirect_to'];
    }

    if (!empty($_GET['redirect_to'])) {
        return $_GET['redirect_to'];
    }

    if (!empty($_SESSION['auth_redirect'])) {
        $url = $_SESSION['auth_redirect'];
        unset($_SESSION['auth_redirect']);
        return $url;
    }

    return '/';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (AuthService::login($_POST['email'], $_POST['password'])) {

        header('Location: ' . getRedirectTarget());
        exit;
    }

    $error = 'Invalid credentials';
}
