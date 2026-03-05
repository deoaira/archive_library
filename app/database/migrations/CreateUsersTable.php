<?php

namespace Database\Migrations;

use Core\Database;

class CreateUsersTable 
{
    public function up(): void
    {
        $db = Database::connection();

        $sql = '
        CREATE TABLE IF NOT EXISTS users (
        id int NOT NULL AUTO_INCREMENT,
        name varchar(32) NOT NULL,
        email varchar(32) NOT NULL,
        password varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY email_unique (email)
        ) ENGINE=InnoDB AUTO_INCREMENT=1003 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

        ';

        $db->query($sql);
    }
}
