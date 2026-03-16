<?php

namespace Core;

use Models\User;
use Models\Student;

class Auth
{
    protected static function setSession(string $guard, int $id): void
    {
        $_SESSION['auth_guard'] = $guard;
        $_SESSION['auth_id'] = $id;
        unset($_SESSION['user_id']); // legacy session key
        session_regenerate_id(true);
    }

    // Backward-compatible admin attempt (used by older code paths).
    public static function attempt(string $email, string $password, ?string $requiredRole = null): bool
    {
        return self::attemptAdmin($email, $password, $requiredRole);
    }

    public static function attemptAdmin(string $email, string $password, ?string $requiredRole = 'admin'): bool
    {
        $user = User::findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        if ($requiredRole !== null) {
            $role = $user['role'] ?? 'user';
            if ($role !== $requiredRole) {
                return false;
            }
        }

        self::setSession('admin', (int) $user['id']);
        return true;
    }

    public static function attemptStudent(string $email, string $password): bool
    {
        $student = Student::findByLogin($email);
        if (!$student) {
            return false;
        }

        $stored = (string) ($student['password'] ?? '');
        $ok = password_verify($password, $stored);

        // Backward-compat: allow plaintext passwords, then upgrade to a hash.
        if (!$ok && hash_equals($stored, $password)) {
            $ok = true;
            $db = \Core\Database::connection();
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare('UPDATE students SET password = ? WHERE student_id = ?');
            $studentId = (int) ($student['student_id'] ?? 0);
            $stmt->bind_param('si', $newHash, $studentId);
            $stmt->execute();
        }

        if (!$ok) {
            return false;
        }

        self::setSession('student', (int) $student['student_id']);
        return true;
    }

    public static function guard(): ?string
    {
        if (isset($_SESSION['auth_guard'], $_SESSION['auth_id'])) {
            return (string) $_SESSION['auth_guard'];
        }

        // Legacy sessions: treat as admin user session.
        if (isset($_SESSION['user_id'])) {
            return 'admin';
        }

        return null;
    }

    public static function id(): ?int
    {
        if (isset($_SESSION['auth_id'])) {
            return (int) $_SESSION['auth_id'];
        }
        if (isset($_SESSION['user_id'])) {
            return (int) $_SESSION['user_id'];
        }
        return null;
    }

    public static function user(): ?array
    {
        $guard = self::guard();
        $id = self::id();

        if (!$guard || !$id) {
            return null;
        }

        if ($guard === 'student') {
            return Student::findById($id);
        }

        return User::findById($id);
    }

    public static function check(): bool
    {
        return self::id() !== null;
    }

    public static function role(): ?string
    {
        if (!self::check()) {
            return null;
        }

        // Students are treated as regular "user" for authorization checks.
        if (self::guard() === 'student') {
            return 'user';
        }

        $user = self::user();
        return $user['role'] ?? 'user';
    }

    public static function requireLogin(string $redirectPath = '/login'): void
    {
        if (!self::check()) {
            header('Location: ' . BASE_URL . $redirectPath);
            exit;
        }

        // Enforce student suspensions (if column exists and suspension is active).
        if (self::guard() === 'student') {
            $student = self::user();
            $untilRaw = is_array($student) ? (string) ($student['suspended_until'] ?? '') : '';
            if ($untilRaw !== '') {
                $ts = strtotime($untilRaw);
                if ($ts !== false && $ts > time()) {
                    self::logout();
                    \Core\Flash::set('alert', [
                        'icon' => 'error',
                        'title' => 'Account Suspended',
                        'text' => 'Your account is suspended until ' . date('M d, Y h:i A', $ts) . '.',
                    ]);
                    header('Location: ' . BASE_URL . '/login');
                    exit;
                }
            }
        }
    }

    public static function requireRole(string $role, string $redirectPath = '/login'): void
    {
        self::requireLogin($redirectPath);

        if (self::role() !== $role) {
            http_response_code(403);
            exit('Forbidden');
        }
    }

    public static function logout(): void
    {
        unset($_SESSION['auth_guard'], $_SESSION['auth_id'], $_SESSION['user_id']);
        session_regenerate_id(true);
    }
}
