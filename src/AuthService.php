<?php

class AuthService
{
    public static function login(string $email, string $password): bool
    {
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

        if (!$user || !$user['is_active']) {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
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

        return true;
    }
}
