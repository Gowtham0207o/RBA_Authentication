<?php

class AuthService
{
    public static function login(string $email, string $password): bool
    {
        Logger::info("Login attempt: {$email}");

        $db = Database::conn();

        $stmt = $db->prepare("
            SELECT id, name, email, password_hash, is_active
            FROM users
            WHERE email = ?
            LIMIT 1
        ");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();

        if (!$user) {
            Logger::warning("Login failed (user not found): {$email}");
            return false;
        }

        if (!$user['is_active']) {
            Logger::warning("Login blocked (inactive user): {$email}");
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            Logger::warning("Login failed (invalid password): {$email}");
            return false;
        }

        $roles = RoleService::getRoles($user['id']);

        Session::login([
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'roles' => $roles
        ]);

        $db->query(
            "UPDATE users SET last_login_at = NOW() WHERE id = {$user['id']}"
        );

        Logger::info("Login success: {$email}");

        return true;
    }
}
