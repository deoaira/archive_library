<?php

namespace Models;

use Core\Model;
use Core\Flash;
class Inventory extends Model
{
    public static function getAll(): array
    {
        $db = self::db();

        $result = $db->query('SELECT * FROM inventories');
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public static function add(array $data): void
    {
        $db = self::db();
        $stmt = $db->prepare('INSERT INTO inventories (sku, product_name, product_description, product_qty, product_price) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssii', $data['sku'], $data['product_name'], $data['product_description'], $data['product_qty'], $data['product_price']);
        if ($stmt->execute()) {
            Flash::set('alert', [
                'icon' => 'success',
                'title' => 'Success',
                'text' => 'Inventory item added successfully.'
            ]);
            header('Location: ' . BASE_URL . '/inventory');
            exit;
        }

        Flash::set('alert', [
            'icon' => 'error',
            'title' => 'Failed',
            'text' => 'Failed to add inventory item.'
        ]);
        header('Location: ' . BASE_URL . '/inventory');
        exit;

    }
}
