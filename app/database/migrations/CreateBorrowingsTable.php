<?php

namespace Database\Migrations;

use Core\Database;

class CreateBorrowingsTable
{
    public function up(): void
    {
        $db = Database::connection();

        $sql = '
CREATE TABLE IF NOT EXISTS `borrowings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `request_id` int(11) NOT NULL,
  `requester_guard` varchar(16) NOT NULL,
  `requester_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `days` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `return_date` date NOT NULL,
  `status` varchar(16) NOT NULL DEFAULT "Borrowed",
  `returned_at` datetime DEFAULT NULL,
  `suspension_applied_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `request_id_unique` (`request_id`),
  KEY `book_id_idx` (`book_id`),
  KEY `requester_idx` (`requester_guard`, `requester_id`),
  KEY `status_idx` (`status`),
  KEY `return_date_idx` (`return_date`)
)';

        $db->query($sql);

        // Best-effort ensure the table has expected columns if it existed before.
        $columns = [
            'request_id' => "ALTER TABLE borrowings ADD COLUMN request_id int(11) NOT NULL",
            'requester_guard' => "ALTER TABLE borrowings ADD COLUMN requester_guard varchar(16) NOT NULL",
            'requester_id' => "ALTER TABLE borrowings ADD COLUMN requester_id int(11) NOT NULL",
            'book_id' => "ALTER TABLE borrowings ADD COLUMN book_id int(11) NOT NULL",
            'days' => "ALTER TABLE borrowings ADD COLUMN days int(11) NOT NULL",
            'borrow_date' => "ALTER TABLE borrowings ADD COLUMN borrow_date date NOT NULL",
            'return_date' => "ALTER TABLE borrowings ADD COLUMN return_date date NOT NULL",
            'status' => "ALTER TABLE borrowings ADD COLUMN status varchar(16) NOT NULL DEFAULT 'Borrowed'",
            'returned_at' => "ALTER TABLE borrowings ADD COLUMN returned_at datetime DEFAULT NULL",
            'suspension_applied_at' => "ALTER TABLE borrowings ADD COLUMN suspension_applied_at datetime DEFAULT NULL",
            'created_at' => "ALTER TABLE borrowings ADD COLUMN created_at timestamp NOT NULL DEFAULT current_timestamp()",
        ];

        foreach ($columns as $col => $alter) {
            $result = $db->query("SHOW COLUMNS FROM borrowings LIKE '{$col}'");
            if ($result && $result->num_rows === 0) {
                $db->query($alter);
            }
        }

        // Best-effort indexes
        $idx = $db->query("SHOW INDEX FROM borrowings WHERE Key_name = 'request_id_unique'");
        if ($idx && $idx->num_rows === 0) {
            $db->query("ALTER TABLE borrowings ADD UNIQUE KEY request_id_unique (request_id)");
        }
        $idx = $db->query("SHOW INDEX FROM borrowings WHERE Key_name = 'return_date_idx'");
        if ($idx && $idx->num_rows === 0) {
            $db->query("ALTER TABLE borrowings ADD KEY return_date_idx (return_date)");
        }
    }
}
