<?php

namespace Database\Migrations;

use Core\Database;

class CreateStudentsTable
{
    public function up(): void
    {
        $db = Database::connection();

        $sql = '
        CREATE TABLE IF NOT EXISTS students (
            student_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            firstname VARCHAR(100) NOT NULL,
            lastname VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            section VARCHAR(50) NOT NULL,
            status VARCHAR(20) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ';

        $db->query($sql);
    }
}
