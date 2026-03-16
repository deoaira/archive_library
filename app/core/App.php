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
        $this->router->get('/admin/login', 'AuthController@showAdminLogin');
        $this->router->post('/admin/login', 'AuthController@adminLogin');
        $this->router->get('/logout', 'AuthController@logout');
        $this->router->get('/seed', 'SystemController@seed');
        $this->router->get('/user-dashboard', 'UserDashboardController@index');
        $this->router->get('/_migrate', 'SystemController@migrate');
        $this->router->get('/_migrate-books', 'SystemController@migrateBooks');
        $this->router->get('/reports', 'ReportsController@index');
        $this->router->post('/create-report', 'ReportsController@create');
        $this->router->delete('/report-delete', 'ReportsController@delete');
        $this->router->get('/profile', 'ProfileController@index');
        $this->router->post('/profile-save', 'ProfileController@save');
        $this->router->get('/book-catalog', 'BookCatalogController@index');
        $this->router->get('/book-request', 'BookRequestController@index');
        $this->router->post('/book-request', 'BookRequestController@submit');
        $this->router->patch('/book-request-status', 'BookRequestController@updateStatus');
        $this->router->get('/book-return-management', 'BookReturnManagementController@index');
        $this->router->patch('/borrowing-status', 'BookReturnManagementController@updateStatus');
        $this->router->patch('/student-suspend', 'BookReturnManagementController@suspendStudent');
        $this->router->get('/user-management', 'UserManagementController@index');
        $this->router->get('/add-user', 'UserManagementController@add');
        $this->router->post('/save-user', 'UserManagementController@store');
        $this->router->get('/update-user', 'UserManagementController@update');
        $this->router->post('/user-update', 'UserManagementController@updateUser');
        $this->router->delete('/student-delete', 'UserManagementController@delete');
        $this->router->get('/track-books', 'TrackBooksController@index');
        $this->router->post('/save-book', 'BookCatalogController@save');
        $this->router->get('/add-book', 'BookCatalogController@add');
        $this->router->get('/update-book', 'BookCatalogController@update');
        $this->router->post('/book-update', 'BookCatalogController@updateBook');
        $this->router->delete('/book-delete', 'BookCatalogController@deleteBook');
        $this->router->get('/browse-books', 'BrowseBooksController@browse');
        $this->router->get('/user-management', 'UserManagementController@index');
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
