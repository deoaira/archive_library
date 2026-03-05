<?php

namespace Database\Migrations;

use Core\Database;

class CreateInventoryTable
{
    public function up(): void
    {
        $db = Database::connection();

        $sql = '
        CREATE TABLE IF NOT EXISTS inventories (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            sku VARCHAR(100) NOT NULL UNIQUE,
            product_name VARCHAR(255) NOT NULL,
            product_description TEXT,
            product_qty INT NOT NULL,
            product_price INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        ';

        $db->query($sql);
    }
}
