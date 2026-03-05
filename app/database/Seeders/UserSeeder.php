<?php

namespace Database\Seeders;

use Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@example.com';

        // Check if user already exists
        $stmt = $this->db->prepare(
            'SELECT id FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            echo "User already exists\n";
            return;
        }

        $passwordHash = password_hash('password123', PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password)
             VALUES (?, ?, ?)'
        );

        $name = 'Admin';
        $stmt->bind_param('sss', $name, $email, $passwordHash);
        $stmt->execute();

        echo "Admin user seeded successfully\n";
    }
}
