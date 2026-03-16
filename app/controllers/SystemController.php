<?php

namespace Controllers;

use Core\Controller;
use Core\Flash;


class SystemController extends Controller
{
    public function seed(): void
    {
        $allowed = ['127.0.0.1', '::1'];

        if (!in_array($_SERVER['REMOTE_ADDR'], $allowed, true)) {
            http_response_code(403);
            exit('Forbidden');
        }

        (new \Database\Seeders\UserSeeder())->run();
        (new \Database\Seeders\StudentSeeder())->run();
    }

    public function migrate(): void
    {
        $secret = \Core\Env::get('MIGRATION_KEY');

        if (($_GET['key'] ?? '') !== $secret) {
            http_response_code(403);
            exit('Forbidden');
        }

        (new \Database\Migrations\CreateDatabase())->up();
        (new \Database\Migrations\CreateUsersTable())->up();
        (new \Database\Migrations\CreateStudentsTable())->up();
        (new \Database\Migrations\CreateReportTable())->up();
        (new \Database\Migrations\CreateBooksTable())->up();
        (new \Database\Migrations\CreateBookRequestsTable())->up();
        (new \Database\Migrations\CreateBorrowingsTable())->up();
        (new \Database\Seeders\UserSeeder())->run();
        (new \Database\Seeders\StudentSeeder())->run();

        Flash::set('alert',[
            'success' => true,
            'icon' => 'success',
            'title' => 'Migration successful',
            'text' => 'The database has been migrated successfully. \nAdmin: admin@example.com / password123 \nStudent: student@example.com / password123'
        ]);

        header('Location: ' . BASE_URL . '/login');
        exit;

        echo 'Migration completed.';
    }

    public function migrateBooks(): void
    {
        $secret = \Core\Env::get('MIGRATION_KEY');

        if (($_GET['key'] ?? '') !== $secret) {
            http_response_code(403);
            exit('Forbidden');
        }

        (new \Database\Migrations\CreateBooksTable())->up();
        (new \Database\Migrations\CreateBookRequestsTable())->up();
        (new \Database\Migrations\CreateBorrowingsTable())->up();

        Flash::set('alert', [
            'success' => true,
            'icon' => 'success',
            'title' => 'Books migration successful',
            'text' => 'Books table updated. Columns (like ISBN and book_banner_image) and book_requests table should now exist.'
        ]);

        header('Location: ' . BASE_URL . '/book-catalog');
        exit;
    }
    
}
