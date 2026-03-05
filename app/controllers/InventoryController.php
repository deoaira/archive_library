<?php

namespace Controllers;

use Core\Controller;
use Models\Inventory;

class InventoryController extends Controller
{
    public function index(): void
    {
        $items = Inventory::getAll();
        $this->render('inventory', [
            'title' => 'Inventory',
            'description' => 'This is the inventory page',
            'items' => $items
        ]);
    }

    public function addItem(): void
    {
        $inventory = new Inventory();
        $sku = $_POST['sku'] ?? '';
        $product_name = $_POST['product_name'] ?? '';
        $product_price = $_POST['product_price'] ?? '0';
        $product_description = $_POST['product_description'] ?? '';
        $product_qty = $_POST['product_qty'] ?? '0';
        
        $data = [
            'sku' => $sku,
            'product_name' => $product_name,
            'product_description' => $product_description,
            'product_qty' => $product_qty,
            'product_price' => $product_price
        ];
        $inventory->add($data);
    }
}
