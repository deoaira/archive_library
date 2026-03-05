<?php

namespace Core;

use mysqli;
use RuntimeException;

class Database
{
    private static ?mysqli $instance = null;

    public static function connection(): mysqli
    {
        if (self::$instance) {
            return self::$instance;
        }

        $host = Env::get('DB_HOST', '127.0.0.1');
        $user = Env::get('DB_USER');
        $pass = Env::get('DB_PASS');
        $db   = Env::get('DB_NAME');
        $port = (int) Env::get('DB_PORT', 3306);
    

        $mysqli = new mysqli($host, $user, $pass, $db, $port);

        if ($mysqli->connect_error) {
            throw new RuntimeException('Database connection failed.');
        }

        $mysqli->set_charset('utf8mb4');

        self::$instance = $mysqli;

        return self::$instance;
    }
}
