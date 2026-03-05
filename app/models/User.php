<?php

namespace Models;

use Core\Model;

class User extends Model
{
    public static function findByEmail(string $email): ?array
    {
        $db = self::db();

        $stmt = $db->prepare(
            'SELECT * FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public static function findById(int $id): ?array
    {
        $db = self::db();

        $stmt = $db->prepare(
            'SELECT * FROM users WHERE id = ?'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }
}
