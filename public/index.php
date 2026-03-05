<?php

declare(strict_types=1);
session_start();

// Error reporting (disable in production)
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Define BASE_PATH FIRST (CRITICAL)
define('BASE_PATH', dirname(__DIR__));

// Autoload (very basic)
spl_autoload_register(function ($class) {
    $path = BASE_PATH . '/app/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) {
        require $path;
    }
});

// Load environment variables BEFORE config
use Core\Env;
Env::load(BASE_PATH . '/.env');

// Load config (can now safely use Env)
require BASE_PATH . '/app/config/config.php';

// Run app
$app = new Core\App();
$app->run();
