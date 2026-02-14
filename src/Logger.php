<?php

final class Logger
{
    private static string $file;

    public static function init(): void
    {
        self::$file = $_SERVER['DOCUMENT_ROOT'] . '/auth/auth.log';
    }

    public static function info(string $message): void
    {
        self::write('INFO', $message);
    }

    public static function warning(string $message): void
    {
        self::write('WARNING', $message);
    }

    public static function error(string $message): void
    {
        self::write('ERROR', $message);
    }

    private static function write(string $level, string $message): void
    {
        if (!self::$file) {
            self::init();
        }

        $line = sprintf(
            "[%s] [%s] %s%s",
            date('Y-m-d H:i:s'),
            $level,
            $message,
            PHP_EOL
        );

        file_put_contents(self::$file, $line, FILE_APPEND);
    }
}
