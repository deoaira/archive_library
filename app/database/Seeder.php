<?php

namespace Database;

use Core\Database;

abstract class Seeder
{
    protected \mysqli $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    abstract public function run(): void;
}
