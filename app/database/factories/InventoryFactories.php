<?php

namespace Database\Factories;

class InventoryFactories
{
    protected static function techCatalog(): array
    {
        return [
            ['name' => 'Gaming Laptop', 'description' => '15.6-inch laptop with RTX graphics and 16GB RAM'],
            ['name' => 'Mechanical Keyboard', 'description' => 'Hot-swappable RGB mechanical keyboard'],
            ['name' => 'Wireless Mouse', 'description' => 'Ergonomic wireless mouse with adjustable DPI'],
            ['name' => '27-inch Monitor', 'description' => '1440p IPS monitor with 144Hz refresh rate'],
            ['name' => 'NVMe SSD 1TB', 'description' => 'PCIe Gen4 NVMe solid-state drive'],
            ['name' => 'Desktop CPU', 'description' => '8-core processor for productivity and gaming'],
            ['name' => 'Graphics Card', 'description' => 'High-performance GPU for 3D and gaming'],
            ['name' => 'Motherboard', 'description' => 'ATX motherboard with Wi-Fi and Bluetooth'],
            ['name' => 'DDR5 RAM 32GB', 'description' => 'Dual-channel memory kit for desktop systems'],
            ['name' => 'Power Supply 750W', 'description' => '80 Plus Gold modular PSU'],
            ['name' => 'Router Wi-Fi 6', 'description' => 'Dual-band Wi-Fi 6 router with gigabit ports'],
            ['name' => 'USB-C Dock', 'description' => 'Docking station with HDMI, Ethernet, and USB ports'],
            ['name' => 'Webcam 1080p', 'description' => 'Full HD webcam with built-in microphone'],
            ['name' => 'NAS Drive 4TB', 'description' => 'High-reliability drive for network storage'],
            ['name' => 'Tablet Pro 11', 'description' => '11-inch tablet for notes, media, and apps'],
        ];
    }

    protected static function randomSku(): string
    {
        return 'TECH-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    }

    public static function make(): array
    {
        $product = self::techCatalog()[array_rand(self::techCatalog())];

        return [
            'sku' => self::randomSku(),
            'product_name' => $product['name'],
            'product_description' => $product['description'],
            'product_qty' => rand(5, 120),
            'product_price' => rand(49, 2499),
        ];
    }

    public static function makeMany(int $count): array
    {
        return array_map(fn() => self::make(), range(1, $count));
    }
}

