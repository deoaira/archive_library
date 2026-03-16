<?php

namespace Database\Seeders;

use Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'student@example.com';

        $stmt = $this->db->prepare('SELECT student_id FROM students WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            // Keep seeded dev account usable after schema changes (e.g., password column length).
            $passwordHash = password_hash('password123', PASSWORD_DEFAULT);
            $phone = 1;
            $address = 'N/A';
            $username = 'student';
            $section = 'N/A';
            $schoolId = '2026-0001';

            $stmt = $this->db->prepare('UPDATE students SET password = ?, phone = ?, address = ?, username = ?, section = ?, school_id = ? WHERE email = ?');
            $stmt->bind_param('sisssss', $passwordHash, $phone, $address, $username, $section, $schoolId, $email);
            $stmt->execute();

            echo "Student already exists (updated): {$email}\n";
            return;
        }

        $passwordHash = password_hash('password123', PASSWORD_DEFAULT);
        $firstname = 'Student';
        $lastname = 'User';
        $username = 'student';
        $schoolId = '2026-0001';
        $phone = 1; // fits unsigned zerofill; user can update later
        $address = 'N/A';
        $section = 'N/A';
        $stmt = $this->db->prepare(
            'INSERT INTO students (firstname, lastname, username, email, phone, address, section, password, school_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('ssssissss', $firstname, $lastname, $username, $email, $phone, $address, $section, $passwordHash, $schoolId);
        $stmt->execute();

        echo "Seeded student: {$email}\n";
    }
}
