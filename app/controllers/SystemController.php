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
    }

    public function migrate(): void
    {
        $secret = \Core\Env::get('MIGRATION_KEY');

        if (($_GET['key'] ?? '') !== $secret) {
            http_response_code(403);
            exit('Forbidden');
        }

        (new \Database\Migrations\CreateDatabase())->up();
        (new \Database\Migrations\CreateStudentsTable())->up();
        (new \Database\Migrations\CreateUsersTable())->up();
        (new \Database\Migrations\CreateInventoryTable())->up();
        (new \Database\Migrations\CreateReportTable())->up();
        (new \Database\Seeders\UserSeeder())->run();

        Flash::set('alert',[
            'success' => true,
            'icon' => 'success',
            'title' => 'Migration successful',
            'text' => 'The database has been migrated successfully. \nThe default user is admin@example.com with password password123.'
        ]);

        header('Location: ' . BASE_URL . '/login');
        exit;

        echo 'Migration completed.';
    }
    public function studentSeed(): void
    {
        $secret = \Core\Env::get('MIGRATION_KEY');

        if (($_GET['key'] ?? '') !== $secret) {
            http_response_code(403);
            exit('Forbidden');
        }

        (new \Database\Seeders\StudentFactorySeeder())->run(20);

        Flash::set('alert',[
            'success' => true,
            'icon' => 'success',
            'title' => 'Student seeding successful',
            'text' => 'The students table has been seeded successfully.'
        ]);

        header('Location: ' . BASE_URL . '/dashboard');
        exit;

        echo 'Student seeding completed.';
    }

    public function inventorySeed(): void
    {
        $secret = \Core\Env::get('MIGRATION_KEY');

        if (($_GET['key'] ?? '') !== $secret) {
            http_response_code(403);
            exit('Forbidden');
        }

        (new \Database\Seeders\InventoryFactorySeeder())->run(25);

        Flash::set('alert', [
            'success' => true,
            'icon' => 'success',
            'title' => 'Inventory seeding successful',
            'text' => 'Technology inventory items have been seeded successfully.'
        ]);

        header('Location: ' . BASE_URL . '/inventory');
        exit;
    }
}
