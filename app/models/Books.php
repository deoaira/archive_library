<?php

namespace Models;

use Core\Model;

class Books extends Model
{
    protected static function hasBannerColumn($db): bool
    {
        $result = $db->query("SHOW COLUMNS FROM books LIKE 'book_banner_image'");
        return (bool) ($result && $result->num_rows > 0);
    }

    public static function getBannerMapByIds(array $bookIds): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $bookIds), static function ($v) {
            return $v > 0;
        })));

        if (count($ids) === 0) {
            return [];
        }

        $db = self::db();
        if (!self::hasBannerColumn($db)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types = str_repeat('i', count($ids));

        $stmt = $db->prepare("SELECT book_id, book_banner_image FROM books WHERE book_id IN ($placeholders)");
        $params = [$types];
        foreach ($ids as $k => $v) {
            $params[] = &$ids[$k];
        }
        call_user_func_array([$stmt, 'bind_param'], $params);
        $stmt->execute();

        $result = $stmt->get_result();
        $map = [];
        while ($row = $result->fetch_assoc()) {
            $map[(int)($row['book_id'] ?? 0)] = (string)($row['book_banner_image'] ?? '');
        }

        return $map;
    }
    
   
    public static function getAll(): array
    {
        $db = self::db();

        $result = $db->query('SELECT * FROM books');
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public static function create(){
    $data = [
            'isbn' => $_POST['isbn'] ?? '',
            'title' => $_POST['title'] ?? '',
            'author' => $_POST['author'] ?? '',
            'category' => $_POST['category'] ?? '',
            'copies' => $_POST['copies'] ?? '',
            'available' => $_POST['available'] ?? '',
            'location_rack' => $_POST['location_rack'] ?? ''
        ];
    $db = self::db();

        $hasBanner = self::hasBannerColumn($db);
        $bannerImage = null;
        if (!empty($_FILES['book_banner_image']['name'] ?? '')) {
            $uploaded = \Core\FileUploader::uploadToLocal($_FILES['book_banner_image']);
            if (!is_string($uploaded) || $uploaded === '') {
                \Core\Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Banner Upload Failed',
                    'text' => 'Please upload a valid image file (jpg, png, webp).'
                ]);
                return false;
            }
            if (!$hasBanner) {
                \Core\Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Migration Required',
                    'text' => 'Database is missing book_banner_image column. Run the books migration first.'
                ]);
                return false;
            }
            $bannerImage = $uploaded;
        }

        if ($hasBanner) {
            $stmt = $db->prepare(
                'INSERT INTO books (isbn, title, author, category, copies, available, location_rack, book_banner_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->bind_param('ssssssss', $data['isbn'], $data['title'], $data['author'], $data['category'], $data['copies'], $data['available'], $data['location_rack'], $bannerImage);
        } else {
            $stmt = $db->prepare(
                'INSERT INTO books (isbn, title, author, category, copies, available, location_rack) VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->bind_param('sssssss', $data['isbn'], $data['title'], $data['author'], $data['category'], $data['copies'], $data['available'], $data['location_rack']);
        }
        
        if($stmt->execute()){
            \Core\Flash::set('alert', [
                'success' => true,
                'icon' => 'success',
                'title' => 'Book added successfully',
                'text' => 'The book has been added successfully.'
            ]);
            return true;
        } else {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Failed to add book',
                'text' => 'There was an error adding the book. Please try again.'
            ]);
            return false;
        }

    }
    public static function getBookById($id): ?array
    {
        $db = self::db();

        $stmt = $db->prepare('SELECT * FROM books WHERE book_id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }
    public static function updateBook($id, $data){
        $db = self::db();
       
        $hasBanner = self::hasBannerColumn($db);
        $bannerImage = null;
        if (!empty($_FILES['book_banner_image']['name'] ?? '')) {
            $uploaded = \Core\FileUploader::uploadToLocal($_FILES['book_banner_image']);
            if (!is_string($uploaded) || $uploaded === '') {
                \Core\Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Banner Upload Failed',
                    'text' => 'Please upload a valid image file (jpg, png, webp).'
                ]);
                return false;
            }
            if (!$hasBanner) {
                \Core\Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Migration Required',
                    'text' => 'Database is missing book_banner_image column. Run the books migration first.'
                ]);
                return false;
            }
            $bannerImage = $uploaded;
        }

        if ($hasBanner && $bannerImage !== null) {
            $stmt = $db->prepare(
                'UPDATE books SET isbn = ?, title = ?, author = ?, category = ?, copies = ?, available = ?, location_rack = ?, book_banner_image = ? WHERE book_id = ?'
            );
            $stmt->bind_param('ssssssssi', $data['isbn'], $data['title'], $data['author'], $data['category'], $data['copies'], $data['available'], $data['location_rack'], $bannerImage, $id);
        } else {
            $stmt = $db->prepare(
                'UPDATE books SET isbn = ?, title = ?, author = ?, category = ?, copies = ?, available = ?, location_rack = ? WHERE book_id = ?'
            );
            $stmt->bind_param('sssssssi', $data['isbn'], $data['title'], $data['author'], $data['category'], $data['copies'], $data['available'], $data['location_rack'], $id);
        }
        
        if($stmt->execute()){
            \Core\Flash::set('alert', [
                'success' => true,
                'icon' => 'success',
                'title' => 'Book updated successfully',
                'text' => 'The book has been updated successfully.'
            ]);
            return true;
        } else {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Failed to update book',
                'text' => 'There was an error updating the book. Please try again.'
            ]);
            return false;
        }
    }
    public static function deleteBook($id): void
    {
        $db = self::db();

        $stmt = $db->prepare('DELETE FROM books WHERE book_id = ?');
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            \Core\Flash::set('alert', [
                'success' => true,
                'icon' => 'success',
                'title' => 'Book deleted successfully',
                'text' => 'The book has been deleted successfully.'
            ]);
        } else {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Failed to delete book',
                'text' => 'There was an error deleting the book. Please try again.'
            ]);
        }
}
}
