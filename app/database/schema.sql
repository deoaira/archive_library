-- Core schema (manual import option).

CREATE TABLE IF NOT EXISTS `students` (
  `student_id` int(11) NOT NULL AUTO_INCREMENT,
  `school_id` varchar(50) DEFAULT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(50) NOT NULL,
  `phone` int(11) unsigned zerofill NOT NULL,
  `address` varchar(50) NOT NULL,
  `section` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `profile_img_name` varchar(255) DEFAULT NULL,
  `suspended_until` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`student_id`),
  UNIQUE KEY `school_id_unique` (`school_id`),
  UNIQUE KEY `username_unique` (`username`),
  UNIQUE KEY `email_unique` (`email`)
);

CREATE TABLE IF NOT EXISTS `books` (
  `book_banner_imgage` varchar(255) DEFAULT NULL,
  `book_id` int(11) NOT NULL AUTO_INCREMENT,
  `isbn` varchar(32) DEFAULT NULL,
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
);




CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(32) NOT NULL,
  `firstname` varchar(64) DEFAULT NULL,
  `lastname` varchar(64) DEFAULT NULL,
  `email` varchar(32) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(16) NOT NULL DEFAULT 'user',
  `phone` varchar(32) DEFAULT NULL,
  `profile_img_name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_unique` (`email`)
);

CREATE TABLE IF NOT EXISTS `reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `report_type` varchar(32) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `file_name` varchar(128) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `book_requests` (
  `book_banner_imgage` varchar(255) DEFAULT NULL,
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `requester_guard` varchar(16) NOT NULL,
  `requester_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `days` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `return_date` date NOT NULL,
  `status` varchar(16) NOT NULL DEFAULT 'Pending',
  `rejection_reason` varchar(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `book_id_idx` (`book_id`),
  KEY `requester_idx` (`requester_guard`, `requester_id`),
  KEY `status_idx` (`status`)
);

CREATE TABLE IF NOT EXISTS `borrowings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `request_id` int(11) NOT NULL,
  `requester_guard` varchar(16) NOT NULL,
  `requester_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `days` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `return_date` date NOT NULL,
  `status` varchar(16) NOT NULL DEFAULT 'Borrowed',
  `returned_at` datetime DEFAULT NULL,
  `suspension_applied_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `request_id_unique` (`request_id`),
  KEY `book_id_idx` (`book_id`),
  KEY `requester_idx` (`requester_guard`, `requester_id`),
  KEY `status_idx` (`status`),
  KEY `return_date_idx` (`return_date`)
);
