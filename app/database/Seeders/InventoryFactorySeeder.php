<?php

namespace Database\Seeders;

use Core\Database;
use Database\Factories\InventoryFactories as InventoryFactory;

class InventoryFactorySeeder
{
    public function run(int $count = 30): void
    {
        $db = Database::connection();

        for ($i = 0; $i < $count; $i++) {
            $data = InventoryFactory::make();

            $stmt = $db->prepare(
                "INSERT INTO inventories (sku, product_name, product_description, product_qty, product_price)
                 VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                'sssii',
                $data['sku'],
                $data['product_name'],
                $data['product_description'],
                $data['product_qty'],
                $data['product_price']
            );

            $stmt->execute();
        }
    }
}

