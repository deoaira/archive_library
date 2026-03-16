<?php

namespace Models;

use Core\Model;

class Student extends Model
{
    protected static function hasTable($db): bool
    {
        $result = $db->query("SHOW TABLES LIKE 'students'");
        return (bool) ($result && $result->num_rows > 0);
    }

    protected static function hasColumn($db, string $column): bool
    {
        $column = trim($column);
        if ($column === '') {
            return false;
        }
        $result = $db->query("SHOW COLUMNS FROM students LIKE '{$column}'");
        return (bool) ($result && $result->num_rows > 0);
    }

    public static function findByEmail(string $email): ?array
    {
        $db = self::db();

        $stmt = $db->prepare('SELECT * FROM students WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public static function findBySchoolId(string $schoolId): ?array
    {
        $db = self::db();
        if (!self::hasTable($db) || !self::hasColumn($db, 'school_id')) {
            return null;
        }

        $schoolId = trim($schoolId);
        if ($schoolId === '') {
            return null;
        }

        $stmt = $db->prepare('SELECT * FROM students WHERE school_id = ? LIMIT 1');
        $stmt->bind_param('s', $schoolId);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public static function findByUsername(string $username): ?array
    {
        $db = self::db();
        if (!self::hasTable($db) || !self::hasColumn($db, 'username')) {
            return null;
        }

        $username = trim($username);
        if ($username === '') {
            return null;
        }

        $stmt = $db->prepare('SELECT * FROM students WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public static function findByLogin(string $identifier): ?array
    {
        $identifier = trim($identifier);
        if ($identifier === '') {
            return null;
        }

        $byEmail = self::findByEmail($identifier);
        if ($byEmail) {
            return $byEmail;
        }

        $bySchoolId = self::findBySchoolId($identifier);
        if ($bySchoolId) {
            return $bySchoolId;
        }

        return self::findByUsername($identifier);
    }

    public static function findById(int $studentId): ?array
    {
        $db = self::db();

        $stmt = $db->prepare('SELECT * FROM students WHERE student_id = ?');
        $stmt->bind_param('i', $studentId);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public static function suspendForWeek(int $studentId, bool $silent = false): bool
    {
        $db = self::db();
        if (!self::hasTable($db) || !self::hasColumn($db, 'suspended_until')) {
            if (!$silent) {
                \Core\Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Migration Required',
                    'text' => 'students.suspended_until column is missing. Run migration then try again.'
                ]);
            }
            return false;
        }

        $studentId = (int) $studentId;
        if ($studentId <= 0) {
            return false;
        }

        $student = self::findById($studentId);
        if (!$student) {
            return false;
        }

        $now = new \DateTimeImmutable('now');
        $currentUntilRaw = (string)($student['suspended_until'] ?? '');
        $base = $now;
        if ($currentUntilRaw !== '') {
            $ts = strtotime($currentUntilRaw);
            if ($ts !== false) {
                $currentUntil = (new \DateTimeImmutable())->setTimestamp($ts);
                if ($currentUntil > $now) {
                    $base = $currentUntil;
                }
            }
        }

        $newUntil = $base->modify('+7 days');
        $newUntilStr = $newUntil->format('Y-m-d H:i:s');

        $stmt = $db->prepare('UPDATE students SET suspended_until = ? WHERE student_id = ?');
        $stmt->bind_param('si', $newUntilStr, $studentId);
        $ok = (bool) $stmt->execute();

        if (!$silent) {
            \Core\Flash::set('alert', $ok ? [
                'success' => true,
                'icon' => 'success',
                'title' => 'Account Suspended',
                'text' => 'Student account suspended until ' . $newUntil->format('M d, Y h:i A') . '.'
            ] : [
                'success' => false,
                'icon' => 'error',
                'title' => 'Suspend Failed',
                'text' => 'Could not suspend the student account.'
            ]);
        }

        return $ok;
    }

    public static function getAllWithBorrowingStats(): array
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return [];
        }

        $hasBorrowings = false;
        $tbl = $db->query("SHOW TABLES LIKE 'borrowings'");
        if ($tbl && $tbl->num_rows > 0) {
            $hasBorrowings = true;
        }

        $sectionSelect = self::hasColumn($db, 'section') ? 's.section' : 'NULL AS section';
        $usernameSelect = self::hasColumn($db, 'username') ? 's.username' : 'NULL AS username';
        $schoolIdSelect = self::hasColumn($db, 'school_id') ? 's.school_id' : 'NULL AS school_id';

        if ($hasBorrowings) {
            $sql = "
                SELECT
                  s.student_id,
                  {$schoolIdSelect},
                  s.firstname,
                  s.lastname,
                  s.email,
                  s.phone,
                  s.address,
                  s.profile_img_name,
                  {$sectionSelect},
                  {$usernameSelect},
                  COUNT(bw.id) AS books_borrowed_count,
                  MAX(bw.borrow_date) AS last_borrowed_date
                FROM students s
                LEFT JOIN borrowings bw
                  ON bw.requester_guard = 'student'
                 AND bw.requester_id = s.student_id
                GROUP BY s.student_id
                ORDER BY s.student_id DESC
            ";
        } else {
            $sql = "
                SELECT
                  s.student_id,
                  {$schoolIdSelect},
                  s.firstname,
                  s.lastname,
                  s.email,
                  s.phone,
                  s.address,
                  s.profile_img_name,
                  {$sectionSelect},
                  {$usernameSelect},
                  0 AS books_borrowed_count,
                  NULL AS last_borrowed_date
                FROM students s
                ORDER BY s.student_id DESC
            ";
        }

        $result = $db->query($sql);
        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function createFromAdmin(array $data): bool
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return false;
        }

        $schoolId = trim((string)($data['school_id'] ?? ''));
        $firstname = trim((string)($data['firstname'] ?? ''));
        $lastname = trim((string)($data['lastname'] ?? ''));
        $email = trim((string)($data['email'] ?? ''));
        $section = trim((string)($data['section'] ?? ''));
        $password = (string)($data['password'] ?? '');

        if ($schoolId === '' || $firstname === '' || $lastname === '' || $email === '' || $password === '') {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Missing Fields',
                'text' => 'School ID, Firstname, Lastname, Email, and Password are required.'
            ]);
            return false;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Invalid Email',
                'text' => 'Please enter a valid email address.'
            ]);
            return false;
        }

        $existingEmail = self::findByEmail($email);
        if ($existingEmail) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Email Exists',
                'text' => 'That email is already registered.'
            ]);
            return false;
        }

        if (self::hasColumn($db, 'school_id')) {
            $existingSchool = self::findBySchoolId($schoolId);
            if ($existingSchool) {
                \Core\Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'School ID Exists',
                    'text' => 'That School ID is already registered.'
                ]);
                return false;
            }
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        // Students table requires phone/address in the default schema; provide safe defaults.
        $phone = 0;
        $address = 'N/A';
        $username = null;
        $profileImg = null;

        if (self::hasColumn($db, 'school_id')) {
            $stmt = $db->prepare('INSERT INTO students (school_id, firstname, lastname, username, email, phone, address, section, password, profile_img_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssssissss', $schoolId, $firstname, $lastname, $username, $email, $phone, $address, $section, $hash, $profileImg);
        } else {
            $stmt = $db->prepare('INSERT INTO students (firstname, lastname, email, phone, address, password, profile_img_name) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssisss', $firstname, $lastname, $email, $phone, $address, $hash, $profileImg);
        }

        if ($stmt->execute()) {
            \Core\Flash::set('alert', [
                'success' => true,
                'icon' => 'success',
                'title' => 'User Added',
                'text' => 'Student account created successfully.'
            ]);
            return true;
        }

        \Core\Flash::set('alert', [
            'success' => false,
            'icon' => 'error',
            'title' => 'Create Failed',
            'text' => 'There was an error creating the student account.'
        ]);
        return false;
    }

    public static function updateFromAdmin(int $studentId, array $data, array $files = []): bool
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return false;
        }

        $studentId = (int) $studentId;
        $existing = self::findById($studentId);
        if (!$existing) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'User Not Found',
                'text' => 'The selected student could not be found.'
            ]);
            return false;
        }

        $schoolId = trim((string)($data['school_id'] ?? ''));
        $firstname = trim((string)($data['firstname'] ?? ''));
        $lastname = trim((string)($data['lastname'] ?? ''));
        $email = trim((string)($data['email'] ?? ''));
        $section = trim((string)($data['section'] ?? ''));
        $password = (string)($data['password'] ?? '');

        if ($schoolId === '' || $firstname === '' || $lastname === '' || $email === '') {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Missing Fields',
                'text' => 'School ID, Firstname, Lastname, and Email are required.'
            ]);
            return false;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Invalid Email',
                'text' => 'Please enter a valid email address.'
            ]);
            return false;
        }

        $otherEmail = self::findByEmail($email);
        if ($otherEmail && (int)($otherEmail['student_id'] ?? 0) !== $studentId) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Email Exists',
                'text' => 'That email is already registered.'
            ]);
            return false;
        }

        if (self::hasColumn($db, 'school_id')) {
            $otherSchool = self::findBySchoolId($schoolId);
            if ($otherSchool && (int)($otherSchool['student_id'] ?? 0) !== $studentId) {
                \Core\Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'School ID Exists',
                    'text' => 'That School ID is already registered.'
                ]);
                return false;
            }
        }

        $set = [
            'firstname = ?',
            'lastname = ?',
            'email = ?',
        ];
        $types = 'sss';
        $params = [$firstname, $lastname, $email];

        if (self::hasColumn($db, 'section')) {
            $set[] = 'section = ?';
            $types .= 's';
            $params[] = $section;
        }

        if (self::hasColumn($db, 'school_id')) {
            $set[] = 'school_id = ?';
            $types .= 's';
            $params[] = $schoolId;
        }

        if ($password !== '') {
            $set[] = 'password = ?';
            $types .= 's';
            $params[] = password_hash($password, PASSWORD_DEFAULT);
        }

        $file = $files['profilePicture'] ?? null;
        if (is_array($file) && !empty($file['name'] ?? '')) {
            $uploaded = \Core\FileUploader::uploadToLocal($file);
            if (!is_string($uploaded) || $uploaded === '') {
                \Core\Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Upload Failed',
                    'text' => 'Please upload a valid image file (jpg, png, webp).'
                ]);
                return false;
            }

            $set[] = 'profile_img_name = ?';
            $types .= 's';
            $params[] = $uploaded;
        }

        $sql = 'UPDATE students SET ' . implode(', ', $set) . ' WHERE student_id = ?';
        $types .= 'i';
        $params[] = $studentId;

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
                'title' => 'User Updated',
                'text' => 'Student account updated successfully.'
            ]);
            return true;
        }

        \Core\Flash::set('alert', [
            'success' => false,
            'icon' => 'error',
            'title' => 'Update Failed',
            'text' => 'There was an error updating the student account.'
        ]);
        return false;
    }

    public static function deleteById(int $studentId): bool
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return false;
        }

        $studentId = (int) $studentId;
        if ($studentId <= 0) {
            return false;
        }

        $stmt = $db->prepare('DELETE FROM students WHERE student_id = ?');
        $stmt->bind_param('i', $studentId);
        $ok = (bool) $stmt->execute();

        \Core\Flash::set('alert', $ok ? [
            'success' => true,
            'icon' => 'success',
            'title' => 'User Deleted',
            'text' => 'Student account deleted successfully.'
        ] : [
            'success' => false,
            'icon' => 'error',
            'title' => 'Delete Failed',
            'text' => 'There was an error deleting the student account.'
        ]);

        return $ok;
    }

    public function update(int $studentId): bool
    {
        $db = self::db();

        $schoolId = trim((string)($_POST['school_id'] ?? ''));
        $firstname = $_POST['firstname'] ?? '';
        $lastname = $_POST['lastname'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = (int) ($_POST['phone'] ?? 0);
        $address = $_POST['address'] ?? '';
        $section = $_POST['section'] ?? '';
        $username = $_POST['username'] ?? '';
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        $existing = self::findById($studentId);
        if (!$existing) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Update failed',
                'text' => 'Student record not found.'
            ]);
            return false;
        }

        $otherEmail = self::findByEmail($email);
        if ($otherEmail && (int)($otherEmail['student_id'] ?? 0) !== (int)$studentId) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Email Exists',
                'text' => 'That email is already registered.'
            ]);
            return false;
        }

        $hasUsername = self::hasColumn($db, 'username');
        $hasSection = self::hasColumn($db, 'section');
        $hasSchoolId = self::hasColumn($db, 'school_id');

        if ($hasSchoolId && $schoolId !== '') {
            $otherSchool = self::findBySchoolId($schoolId);
            if ($otherSchool && (int)($otherSchool['student_id'] ?? 0) !== (int)$studentId) {
                \Core\Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'School ID Exists',
                    'text' => 'That School ID is already registered.'
                ]);
                return false;
            }
        }

        $username = trim((string) $username);
        if ($hasUsername && $username !== '') {
            $otherUser = self::findByUsername($username);
            if ($otherUser && (int)($otherUser['student_id'] ?? 0) !== (int)$studentId) {
                \Core\Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Username Exists',
                    'text' => 'That username is already taken.'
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
            'address = ?',
        ];
        $types = 'sss' . 'i' . 's';
        $params = [$firstname, $lastname, $email, $phone, $address];

        if ($hasSchoolId) {
            $set[] = 'school_id = ?';
            $types .= 's';
            $params[] = ($schoolId === '') ? null : $schoolId;
        }

        if ($hasSection) {
            $set[] = 'section = ?';
            $types .= 's';
            $params[] = (string) $section;
        }

        if ($hasUsername) {
            $set[] = 'username = ?';
            $types .= 's';
            $params[] = ($username === '') ? null : $username;
        }

        if ($updatePassword) {
            $set[] = 'password = ?';
            $types .= 's';
            $params[] = (string) $passwordHash;
        }

        if ($profilePicture !== null) {
            $set[] = 'profile_img_name = ?';
            $types .= 's';
            $params[] = $profilePicture;
        }

        $sql = 'UPDATE students SET ' . implode(', ', $set) . ' WHERE student_id = ?';
        $types .= 'i';
        $params[] = $studentId;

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
                'title' => 'Profile updated',
                'text' => 'Your profile has been updated successfully.'
            ]);
            return true;
        }

        \Core\Flash::set('alert', [
            'success' => false,
            'icon' => 'error',
            'title' => 'Update failed',
            'text' => 'There was an error updating your profile.'
        ]);
        return false;
    }
}
