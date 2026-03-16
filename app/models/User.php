<?php

namespace Models;

use Core\Model;

class User extends Model
{
    public static function findByEmail(string $email): ?array
    {
        $db = self::db();

        $stmt = $db->prepare(
            'SELECT * FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public static function findById(int $id): ?array
    {
        $db = self::db();

        $stmt = $db->prepare(
            'SELECT * FROM users WHERE id = ?'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function update(int $userId): bool
    {
        $db = self::db();

        $firstname = trim((string)($_POST['firstname'] ?? ''));
        $lastname = trim((string)($_POST['lastname'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $newPassword = (string)($_POST['new_password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');

        $existing = self::findById($userId);
        if (!$existing) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Update failed',
                'text' => 'User record not found.'
            ]);
            return false;
        }

        if ($email !== '') {
            $stmt = $db->prepare('SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1');
            $stmt->bind_param('si', $email, $userId);
            $stmt->execute();
            $dup = $stmt->get_result()->fetch_assoc();
            if ($dup) {
                \Core\Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Email Exists',
                    'text' => 'That email is already registered.'
                ]);
                return false;
            }
        }

        $updatePassword = false;
        $passwordHash = null;
        if ($newPassword !== '') {
            if ($newPassword !== $confirmPassword) {
                \Core\Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Password Mismatch',
                    'text' => 'New password and confirm password do not match.'
                ]);
                return false;
            }
            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $updatePassword = true;
        }

        $profilePicture = null;
        if (!empty($_FILES['profilePicture']) && ($_FILES['profilePicture']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $uploaded = \Core\FileUploader::uploadToLocal($_FILES['profilePicture']);
            if (is_string($uploaded) && $uploaded !== '') {
                $profilePicture = $uploaded;
            }
        }

        $set = [
            'firstname = ?',
            'lastname = ?',
            'email = ?',
            'phone = ?',
        ];
        $types = 'ssss';
        $params = [$firstname, $lastname, $email, $phone];

        if ($updatePassword) {
            $set[] = 'password = ?';
            $types .= 's';
            $params[] = (string)$passwordHash;
        }

        if ($profilePicture !== null) {
            $set[] = 'profile_img_name = ?';
            $types .= 's';
            $params[] = $profilePicture;
        }

        $sql = 'UPDATE users SET ' . implode(', ', $set) . ' WHERE id = ?';
        $types .= 'i';
        $params[] = $userId;

        $stmt = $db->prepare($sql);
        $bind = [$types];
        foreach ($params as $k => $v) {
            $bind[] = &$params[$k];
        }
        call_user_func_array([$stmt, 'bind_param'], $bind);

        if ($stmt->execute()) {
            \Core\Flash::set('alert', [
                'success' => true,
                'icon' => 'success',
                'title' => 'User updated successfully',
                'text' => 'The user has been updated successfully.'
            ]);
            return true;
        }

        \Core\Flash::set('alert', [
            'success' => false,
            'icon' => 'error',
            'title' => 'Failed to update user',
            'text' => 'There was an error updating the user.'
        ]);
        return false;
    }
}
