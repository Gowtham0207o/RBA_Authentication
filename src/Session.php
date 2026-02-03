<?php

final class Session
{
    private const USER_KEY = 'auth_user';
    private const META_KEY = 'auth_meta';

    /**
     * Initialize session safely
     * Call once from load.php
     */
    public static function init(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {

            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'secure'   => isset($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            session_start();
        }
    }

    /**
     * Create authenticated session
     */
    public static function login(array $user): void
    {
        self::regenerate();

        $_SESSION[self::USER_KEY] = [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'roles' => $user['roles']
        ];

        $_SESSION[self::META_KEY] = [
            'login_at' => time(),
            'ip'       => $_SERVER['REMOTE_ADDR'] ?? null,
            'ua'       => self::userAgentHash()
        ];
    }

    /**
     * Get authenticated user
     */
    public static function user(): ?array
    {
        return $_SESSION[self::USER_KEY] ?? null;
    }

    /**
     * Check if user is authenticated
     */
    public static function check(): bool
    {
        return isset($_SESSION[self::USER_KEY]);
    }

    /**
     * Authorization helper
     */
    public static function hasRole(string $role): bool
    {
        $user = self::user();

        return $user && in_array($role, $user['roles'], true);
    }

    /**
     * Destroy session securely
     */
    public static function logout(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
        }
    }

    /**
     * Rotate session ID (anti fixation)
     */
    private static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    /**
     * Hash user agent (light device binding)
     */
    private static function userAgentHash(): string
    {
        return hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
    }
}
