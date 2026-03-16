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
        student_id int NOT NULL AUTO_INCREMENT,
        school_id varchar(50) NULL,
        firstname varchar(50) NOT NULL,
        lastname varchar(50) NOT NULL,
        username varchar(50) NULL,
        email varchar(50) NOT NULL,
        phone int(11) unsigned zerofill NOT NULL,
        address varchar(50) NOT NULL,
        section varchar(50) NULL,
        password varchar(255) NOT NULL,
        profile_img_name varchar(255) NULL,
        suspended_until datetime NULL,
        created_at timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (student_id),
        UNIQUE KEY school_id_unique (school_id),
        UNIQUE KEY username_unique (username),
        UNIQUE KEY email_unique (email)
        );
        ';

        $db->query($sql);

        // If the table already existed, make sure newer columns exist too.
        $columnsToEnsure = [
            // Use NULL/default-friendly adds so existing rows don't break on ALTER.
            'school_id' => "ADD COLUMN school_id varchar(50) NULL",
            'firstname' => "ADD COLUMN firstname varchar(50) NULL",
            'lastname' => "ADD COLUMN lastname varchar(50) NULL",
            'username' => "ADD COLUMN username varchar(50) NULL",
            'email' => "ADD COLUMN email varchar(50) NULL",
            'phone' => "ADD COLUMN phone int(11) unsigned zerofill NULL",
            'address' => "ADD COLUMN address varchar(50) NULL",
            'section' => "ADD COLUMN section varchar(50) NULL",
            'password' => "ADD COLUMN password varchar(255) NULL",
            'profile_img_name' => "ADD COLUMN profile_img_name varchar(255) NULL",
            'suspended_until' => "ADD COLUMN suspended_until datetime NULL",
        ];

        foreach ($columnsToEnsure as $col => $alterFragment) {
            $result = $db->query("SHOW COLUMNS FROM students LIKE '{$col}'");
            if ($result && $result->num_rows === 0) {
                $db->query("ALTER TABLE students {$alterFragment}");
            }
        }

        // Ensure email has a unique index.
        $idx = $db->query("SHOW INDEX FROM students WHERE Key_name = 'email_unique'");
        if ($idx && $idx->num_rows === 0) {
            $db->query("ALTER TABLE students ADD UNIQUE KEY email_unique (email)");
        }

        // Ensure username has a unique index.
        $idx = $db->query("SHOW INDEX FROM students WHERE Key_name = 'username_unique'");
        if ($idx && $idx->num_rows === 0) {
            $db->query("ALTER TABLE students ADD UNIQUE KEY username_unique (username)");
        }

        // Ensure school_id has a unique index.
        $idx = $db->query("SHOW INDEX FROM students WHERE Key_name = 'school_id_unique'");
        if ($idx && $idx->num_rows === 0) {
            $db->query("ALTER TABLE students ADD UNIQUE KEY school_id_unique (school_id)");
        }

        // Ensure password column can store password hashes (common issue: varchar(50) truncation).
        $pwCol = $db->query("SHOW COLUMNS FROM students LIKE 'password'");
        if ($pwCol && ($row = $pwCol->fetch_assoc())) {
            $type = strtolower((string) ($row['Type'] ?? ''));
            if ($type !== '' && strpos($type, 'varchar(255)') === false) {
                // Use NULL here to avoid ALTER failures on existing rows with NULL passwords.
                $db->query("ALTER TABLE students MODIFY password varchar(255) NULL");
            }
        }
    }
}
