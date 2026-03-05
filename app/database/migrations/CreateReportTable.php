<?php

namespace Database\Migrations;

use Core\Database;

class CreateReportTable
{
    public function up(): void
    {
        $db = Database::connection();

        $sql = '
       CREATE TABLE `reports` (
        `id` int NOT NULL AUTO_INCREMENT,
        `report_type` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
        `name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
        `file_name` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
        )
        ';

        $db->query($sql);
    }
}
