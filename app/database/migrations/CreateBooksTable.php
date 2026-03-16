<?php

namespace Database\Migrations;

use Core\Database;

class CreateBooksTable
{
    public function up(): void
    {
        $db = Database::connection();

        $sql = '


CREATE TABLE IF NOT EXISTS `books` (
  `book_id` int(11) NOT NULL AUTO_INCREMENT,
  `isbn` varchar(32) NULL,
  `title` varchar(50) NOT NULL,
  `publication_date` date NOT NULL,
  `author` varchar(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `copies` int(11) NOT NULL,
  `available` varchar(50) NOT NULL,
  `location_rack` varchar(50) NOT NULL,
  `book_banner_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`book_id`),
  KEY `isbn_idx` (`isbn`)
) 
        ';

        $db->query($sql);

        // If the table already existed, make sure `isbn` exists too.
        $result = $db->query("SHOW COLUMNS FROM books LIKE 'isbn'");
        if ($result && $result->num_rows === 0) {
            $ok = $db->query("ALTER TABLE books ADD COLUMN isbn varchar(32) NULL");
            if ($ok) {
                $idx = $db->query("SHOW INDEX FROM books WHERE Key_name = 'isbn_idx'");
                if ($idx && $idx->num_rows === 0) {
                    $db->query("ALTER TABLE books ADD KEY isbn_idx (isbn)");
                }
            }
        }

        $bannerResult = $db->query("SHOW COLUMNS FROM books LIKE 'book_banner_image'");
        if ($bannerResult && $bannerResult->num_rows === 0) {
            $db->query("ALTER TABLE books ADD COLUMN book_banner_image varchar(255) NULL");
        }
    }
}
