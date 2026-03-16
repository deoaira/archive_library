<?php
namespace Core;

class FileUploader
{
    public static function uploadToLocal($file): string
    {
        $configured = trim((string)($_ENV['FILE_UPLOAD_DIRECTORY'] ?? 'uploads'));
        if ($configured === '') {
            $configured = 'uploads';
        }

        // Prefer writing to the public directory so files can be served by the web server.
        // - If FILE_UPLOAD_DIRECTORY is absolute, use it as-is.
        // - If it starts with "public/", treat it as relative to BASE_PATH.
        // - Otherwise, treat it as a folder under BASE_PATH/public/.
        $isAbsolute = preg_match('/^[A-Za-z]:[\/\\\\]/', $configured) === 1
            || strpos($configured, '/') === 0
            || strpos($configured, '\\\\') === 0;

        if ($isAbsolute) {
            $targetDir = rtrim($configured, '/\\') . DIRECTORY_SEPARATOR;
        } else {
            $normalized = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $configured);
            $publicPrefix = 'public' . DIRECTORY_SEPARATOR;

            if (strpos($normalized, $publicPrefix) === 0) {
                $targetDir = rtrim(BASE_PATH . DIRECTORY_SEPARATOR . $normalized, '/\\') . DIRECTORY_SEPARATOR;
            } else {
                $targetDir = rtrim(BASE_PATH . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . $normalized, '/\\') . DIRECTORY_SEPARATOR;
            }
        }

        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            return false;
        }

        $originalName = (string) ($file['name'] ?? '');
        $originalName = basename($originalName);
        $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xlsx', 'webp'];
        if (!in_array($fileExt, $allowed)) {
            return false;
        }

        $newFileName = uniqid('', true) . '.' . $fileExt;
        $targetFilePath = $targetDir . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
            return $newFileName; // Return the stored file name for database storage
        }

        return false; // Return false if file upload fails
    }
}

?>
