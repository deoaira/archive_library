<?php

namespace Core;

class Flash
{
    public static function set(string $key, array $data): void
    {
        
        $_SESSION['_flash'][$key] = $data;
        
    }

    public static function get(string $key): ?array
    {
        if (!isset($_SESSION['_flash'][$key])) {
            return null;
        }

        $data = $_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]);

        return $data;
    }
}
