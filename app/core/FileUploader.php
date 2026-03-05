<?php
namespace Core;

class FileUploader
{
    public static function uploadToLocal($file): string
    {
        $targetDir = rtrim($_ENV['FILE_UPLOAD_DIRECTORY'] ?? 'uploads', '/\\') . DIRECTORY_SEPARATOR;

        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            return false;
        }

        $originalName = $file['name'];
        $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'png', 'pdf', 'doc', 'docx'];
        if (!in_array($fileExt, $allowed)) {
            return false;
        }

        $newFileName = uniqid() . '.' . $fileExt;
        $targetFilePath = $targetDir . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
            return $newFileName; // Return the new file name for database storage
        }

        return false; // Return false if file upload fails
    }
}

?>