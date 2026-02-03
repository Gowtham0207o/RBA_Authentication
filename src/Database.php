<?php

class Database
{
    private static ?mysqli $conn = null;

    public static function conn(): mysqli
    {
        if (!self::$conn) {

            self::$conn = new mysqli(
                auth_config('db_server'),
                auth_config('db_user'),
                auth_config('db_pass'),
                auth_config('db_name')
            );

            if (self::$conn->connect_error) {
                throw new Exception('Database connection failed');
            }
        }

        return self::$conn;
    }
}
