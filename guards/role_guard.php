<?php

function require_role(string $role): void
{
    $user = Session::user();

    if (!$user || !in_array($role, $user['roles'], true)) {
        http_response_code(403);
        exit('Access denied');
    }
}
