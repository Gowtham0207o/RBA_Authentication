<?php

class RoleService
{
    public static function getRoles(int $userId): array
    {
        $db = Database::conn();

        $stmt = $db->prepare("
            SELECT r.role_name
            FROM roles r
            JOIN user_roles ur ON ur.role_id = r.id
            WHERE ur.user_id = ?
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        return array_column(
            $stmt->get_result()->fetch_all(MYSQLI_ASSOC),
            'role_name'
        );
    }
}
 