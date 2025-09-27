<?php

class DB
{
    public static $host = 'localhost';
    public static $user = 'root';
    public static $pass = 'root';
    public static $db  = 'app_db';
    private static $conn = null;

    public static function conn()
    {
        if (self::$conn === null) {
            self::$conn = new mysqli(self::$host, self::$user, self::$pass, self::$db);
            if (self::$conn->connect_error) {
                die('Database Error:' . self::$conn->connect_error);
            }
        }
        return self::$conn;
    }
}
