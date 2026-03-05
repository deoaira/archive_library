<?php

namespace Database\Migrations;

use Core\Env;
use mysqli;

class CreateDatabase
{
    public function up(): void
    {
        $host = Env::get('DB_HOST', '127.0.0.1');
        $user = Env::get('DB_USER');
        $pass = Env::get('DB_PASS');
        $dbName = Env::get('DB_NAME');

        // connect WITHOUT selecting database
        $conn = new mysqli($host, $user, $pass);

        if ($conn->connect_error) {
            die('Connection failed: ' . $conn->connect_error);
        }

        $sql = "CREATE DATABASE IF NOT EXISTS `$dbName`
                CHARACTER SET utf8mb4
                COLLATE utf8mb4_unicode_ci";

        $conn->query($sql);
        $conn->close();
    }
}
