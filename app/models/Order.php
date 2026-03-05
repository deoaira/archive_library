<?php
namespace Models;

use Core\Model;

class Order extends Model
{
    public static function getAll(): array
    {
        $db = self::db();

        $result = $db->query('SELECT * FROM students');
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>