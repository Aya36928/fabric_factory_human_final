<?php

class Database
{
    private static ?mysqli $connection = null;

    public static function connection(): mysqli
    {
        if (self::$connection instanceof mysqli) {
            return self::$connection;
        }

        self::$connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if (self::$connection->connect_error) {
            die('خطأ في الاتصال بقاعدة البيانات.');
        }

        self::$connection->set_charset('utf8mb4');

        return self::$connection;
    }
}
