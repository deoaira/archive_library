<?php

//define('BASE_PATH', dirname(__DIR__, 2));
define('BASE_URL', Core\Env::get('APP_URL', 'http://localhost/bootstrap/public'));
define('ASSET_URL', BASE_URL . '/assets');

return [
    'app_name' => 'My Vanilla PHP App',
    'env' => Core\Env::get('APP_ENV', 'production'),
    'debug' => Core\Env::get('APP_DEBUG', false),
];

