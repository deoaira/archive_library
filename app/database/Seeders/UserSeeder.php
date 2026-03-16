<?php

namespace Database\Seeders;

use Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $hasRoleColumn = false;
        $result = $this->db->query("SHOW COLUMNS FROM users LIKE 'role'");
        if ($result && $result->num_rows > 0) {
            $hasRoleColumn = true;
        }

        // Self-heal older databases created before the `role` column existed.
        if (!$hasRoleColumn) {
            $this->db->query("ALTER TABLE users ADD COLUMN role varchar(16) NOT NULL DEFAULT 'user'");
            $result = $this->db->query("SHOW COLUMNS FROM users LIKE 'role'");
            if ($result && $result->num_rows > 0) {
                $hasRoleColumn = true;
            }
        }

        $this->seedUser('Admin', 'admin@example.com', 'password123', $hasRoleColumn ? 'admin' : null);
        $this->seedUser('User', 'user@example.com', 'password123', $hasRoleColumn ? 'user' : null);
    }

    protected function seedUser(string $name, string $email, string $plainPassword, ?string $role): void
    {
        // Check if user already exists
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            if ($role !== null) {
                $stmt = $this->db->prepare('UPDATE users SET role = ? WHERE email = ?');
                $stmt->bind_param('ss', $role, $email);
                $stmt->execute();
            }
            echo "User already exists: {$email}\n";
            return;
        }

        $passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);

        if ($role !== null) {
            $stmt = $this->db->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $name, $email, $passwordHash, $role);
        } else {
            $stmt = $this->db->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $name, $email, $passwordHash);
        }

        $stmt->execute();

        echo "Seeded user: {$email}\n";
    }
}
