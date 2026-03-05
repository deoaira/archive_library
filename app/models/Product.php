<?php

namespace Models;

use Core\Model;

class Product extends Model
{
    public static function getAll(): array
    {
        $db = self::db();

        $result = $db->query('SELECT * FROM products');
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
