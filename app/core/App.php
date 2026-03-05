<?php

namespace Core;

class App
{
    protected Router $router;

    public function __construct()
    {
        $this->router = new Router();
        $this->registerRoutes();
    }

    protected function registerRoutes(): void
    {
        $this->router->get('/', 'RootController@index');
        $this->router->get('/about', 'AboutController@index');
        $this->router->get('/dashboard', 'DashboardController@index');
        $this->router->get('/login', 'AuthController@showLogin');
        $this->router->post('/login', 'AuthController@login');
        $this->router->get('/logout', 'AuthController@logout');
        $this->router->get('/seed', 'SystemController@seed');
        $this->router->get('/orders', 'OrdersController@index');
        $this->router->post('/addrecord', 'DashboardController@addStudent');
        $this->router->put('/updaterecord', 'DashboardController@updateStudent');
        $this->router->get('/_migrate', 'SystemController@migrate');
        $this->router->get('/_student_seed', 'SystemController@studentSeed');
        $this->router->get('/_inventory_seed', 'SystemController@inventorySeed');
        $this->router->post('/students/update', 'DashboardController@updateStudent');
        $this->router->get('/students/delete/{id}', 'DashboardController@deleteStudent');
        $this->router->get('/products','ProductController@products');
        $this->router->get('/inventory', 'InventoryController@index');
        $this->router->post('/addItem', 'InventoryController@addItem');
        $this->router->get('/reports', 'ReportsController@index');
        $this->router->post('/create-report', 'ReportsController@create');
    }

    public function run(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Remove /bootstrap/public from URI
        $basePath = dirname($_SERVER['SCRIPT_NAME']);
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        // Normalize
        $uri = '/' . trim($uri, '/');
        $uri = $uri === '/' ? '/' : rtrim($uri, '/');

        $this->router->dispatch($uri);
    }
}
