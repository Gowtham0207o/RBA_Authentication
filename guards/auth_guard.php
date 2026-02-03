<?php
/**
 * Web Authentication Guard
 * ------------------------
 * - Protects pages that require login
 * - Stores intended URL
 * - Redirects to generic login page
 * - Completely app-agnostic
 */

require_once __DIR__ . '/../load.php';

/**
 * If user is not authenticated,
 * remember where they wanted to go
 * and redirect to login
 */
if (!Session::check()) {

    // Store the exact requested URL (path + query)
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';

    // Prevent infinite redirect loops
    if (!str_contains($requestUri, '/auth/public/login.php')) {
        $_SESSION['auth_redirect'] = $requestUri;
    }

    header('Location: /auth/public/login.php');
    exit;
}
