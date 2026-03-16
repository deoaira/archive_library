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
        firstname varchar(64) NULL,
        lastname varchar(64) NULL,
        email varchar(32) NOT NULL,
        password varchar(255) NOT NULL,
        role varchar(16) NOT NULL DEFAULT \'user\',
        phone varchar(32) NULL,
        profile_img_name varchar(255) NULL,
        PRIMARY KEY (id),
        UNIQUE KEY email_unique (email)
        );
        ';

        $db->query($sql);

        // If the table already existed, make sure newer columns exist too.
        $columnsToEnsure = [
            // column => SQL fragment to add it
            'role' => "ADD COLUMN role varchar(16) NOT NULL DEFAULT 'user'",
            'firstname' => "ADD COLUMN firstname varchar(64) NULL",
            'lastname' => "ADD COLUMN lastname varchar(64) NULL",
            'phone' => "ADD COLUMN phone varchar(32) NULL",
            'profile_img_name' => "ADD COLUMN profile_img_name varchar(255) NULL",
        ];

        foreach ($columnsToEnsure as $col => $alterFragment) {
            $result = $db->query("SHOW COLUMNS FROM users LIKE '{$col}'");
            if ($result && $result->num_rows === 0) {
                $db->query("ALTER TABLE users {$alterFragment}");
            }
        }
    }
}
