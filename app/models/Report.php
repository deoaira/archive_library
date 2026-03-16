<?php

namespace Models;

use Core\Model;

class Report extends Model
{
    public static function getAll(): array
    {
        $db = self::db();

        $result = $db->query('SELECT * FROM reports');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function findById(int $id): ?array
    {
        $db = self::db();
        $id = (int) $id;
        if ($id <= 0) {
            return null;
        }

        $stmt = $db->prepare('SELECT * FROM reports WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public static function create(): void
    {
        $db = self::db();
        
        $reportType = trim($_POST['report_type'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $fileName = \Core\FileUploader::uploadToLocal($_FILES['file_name'] ?? []);
        if (!$fileName) {
            \Core\Flash::set('alert', [
                'icon' => 'error',
                'title' => 'Error',
                'text' => 'File upload failed. Please ensure you are uploading a valid file type (jpg, png, pdf, doc, docx).'
            ]);
            return;
        }

        $stmt = $db->prepare('INSERT INTO reports (report_type, name, file_name) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $reportType, $name, $fileName);
        if ($stmt->execute()) {
            \Core\Flash::set('alert', [
                'icon' => 'success',
                'title' => 'Success',
                'text' => 'Report created successfully'
            ]);
        } else {
            \Core\Flash::set('alert', [
                'icon' => 'error',
                'title' => 'Error',
                'text' => 'Database error while creating report.'
            ]);
        }
       
    }

    public static function deleteById(int $id): bool
    {
        $db = self::db();
        $id = (int) $id;
        if ($id <= 0) {
            return false;
        }

        $row = self::findById($id);
        if (!$row) {
            return false;
        }

        $stmt = $db->prepare('DELETE FROM reports WHERE id = ?');
        $stmt->bind_param('i', $id);
        if (!$stmt->execute()) {
            return false;
        }

        $deleted = $stmt->affected_rows > 0;
        if (!$deleted) {
            return false;
        }

        $file = trim((string)($row['file_name'] ?? ''));
        if ($file !== '') {
            $safe = basename($file);
            if ($safe !== '' && strpos($safe, '..') === false) {
                $path = BASE_PATH . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $safe;
                if (is_file($path)) {
                    @unlink($path);
                }
            }
        }

        return true;
    }
}
