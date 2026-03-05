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
}
