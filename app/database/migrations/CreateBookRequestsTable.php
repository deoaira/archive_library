<?php

namespace Database\Migrations;

use Core\Database;

class CreateBookRequestsTable
{
    public function up(): void
    {
        $db = Database::connection();

        $sql = '
CREATE TABLE IF NOT EXISTS `book_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `requester_guard` varchar(16) NOT NULL,
  `requester_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `days` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `return_date` date NOT NULL,
  `status` varchar(16) NOT NULL DEFAULT "Pending",
  `rejection_reason` varchar(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `book_id_idx` (`book_id`),
  KEY `requester_idx` (`requester_guard`, `requester_id`),
  KEY `status_idx` (`status`)
)';

        $db->query($sql);

        // Best-effort ensure the table has expected columns if it existed before.
        $columns = [
            'requester_guard' => "ALTER TABLE book_requests ADD COLUMN requester_guard varchar(16) NOT NULL",
            'requester_id' => "ALTER TABLE book_requests ADD COLUMN requester_id int(11) NOT NULL",
            'book_id' => "ALTER TABLE book_requests ADD COLUMN book_id int(11) NOT NULL",
            'days' => "ALTER TABLE book_requests ADD COLUMN days int(11) NOT NULL",
            'borrow_date' => "ALTER TABLE book_requests ADD COLUMN borrow_date date NOT NULL",
            'return_date' => "ALTER TABLE book_requests ADD COLUMN return_date date NOT NULL",
            'status' => "ALTER TABLE book_requests ADD COLUMN status varchar(16) NOT NULL DEFAULT 'Pending'",
            'rejection_reason' => "ALTER TABLE book_requests ADD COLUMN rejection_reason varchar(64) DEFAULT NULL",
            'created_at' => "ALTER TABLE book_requests ADD COLUMN created_at timestamp NOT NULL DEFAULT current_timestamp()",
        ];

        foreach ($columns as $col => $alter) {
            $result = $db->query("SHOW COLUMNS FROM book_requests LIKE '{$col}'");
            if ($result && $result->num_rows === 0) {
                $db->query($alter);
            }
        }
    }
}
