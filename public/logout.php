<?php
/**
 * Web Logout Endpoint
 * -------------------
 * - Destroys authentication session
 * - Clears redirect state
 * - Redirects to login (generic)
 * - App-agnostic and reusable
 */

require_once __DIR__ . '/../load.php';

/**
 * Fully terminate session securely
 */
Session::logout();

/**
 * Clear any pending redirect targets
 */
unset($_SESSION['auth_redirect']);

/**
 * Redirect to login page
 * (Auth system never redirects to app routes)
 */
header('Location: /auth/public/login.php');
exit;
