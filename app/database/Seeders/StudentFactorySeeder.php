<?php

namespace Database\Seeders;

use Core\Database;
use Database\Factories\StudentFactories as StudentFactory;

class StudentFactorySeeder
{
    public function run(int $count = 50): void
    {
        $db = Database::connection();

        for ($i = 0; $i < $count; $i++) {

            $data = StudentFactory::make();

            $stmt = $db->prepare(
                "INSERT INTO students (firstname, lastname, email, section, status)
                 VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                'sssss',
                $data['firstname'],
                $data['lastname'],
                $data['email'],
                $data['section'],
                $data['status']
            );

            $stmt->execute();
        }
    }
}

?>