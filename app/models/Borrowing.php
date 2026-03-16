<?php

namespace Models;

use Core\Model;

class Borrowing extends Model
{
    protected static function hasTable($db): bool
    {
        $result = $db->query("SHOW TABLES LIKE 'borrowings'");
        return (bool) ($result && $result->num_rows > 0);
    }

    protected static function hasColumn($db, string $column): bool
    {
        $column = trim($column);
        if ($column === '') {
            return false;
        }
        $result = $db->query("SHOW COLUMNS FROM borrowings LIKE '{$column}'");
        return (bool) ($result && $result->num_rows > 0);
    }

    protected static function hasBookRequestsTable($db): bool
    {
        $result = $db->query("SHOW TABLES LIKE 'book_requests'");
        return (bool) ($result && $result->num_rows > 0);
    }

    public static function isReady(): bool
    {
        $db = self::db();
        return self::hasTable($db) && self::hasBookRequestsTable($db);
    }

    protected static function bookRequestsHasRejectionReasonColumn($db): bool
    {
        $result = $db->query("SHOW COLUMNS FROM book_requests LIKE 'rejection_reason'");
        return (bool) ($result && $result->num_rows > 0);
    }

    public static function getAllWithDetails(): array
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return [];
        }

        $studentSuspSelect = 'NULL AS student_suspended_until';
        $col = $db->query("SHOW COLUMNS FROM students LIKE 'suspended_until'");
        if ($col && $col->num_rows > 0) {
            $studentSuspSelect = 's.suspended_until AS student_suspended_until';
        }

        $sql = "
            SELECT
              bw.id,
              bw.request_id,
              bw.requester_guard,
              bw.requester_id,
              bw.book_id,
              bw.days,
              bw.borrow_date,
              bw.return_date,
              bw.status,
              bw.returned_at,
              " . (self::hasColumn($db, 'suspension_applied_at') ? 'bw.suspension_applied_at' : 'NULL AS suspension_applied_at') . ",
              bw.created_at,
              b.title AS book_title,
              b.book_banner_image,
              CASE
                WHEN bw.requester_guard = 'student' THEN CONCAT(COALESCE(s.firstname,''), ' ', COALESCE(s.lastname,''))
                ELSE COALESCE(CONCAT(COALESCE(u.firstname,''), ' ', COALESCE(u.lastname,'')), u.name, '')
              END AS requester_name,
              CASE
                WHEN bw.requester_guard = 'student' THEN s.email
                ELSE u.email
              END AS requester_email
              ,
              {$studentSuspSelect}
            FROM borrowings bw
            LEFT JOIN books b ON b.book_id = bw.book_id
            LEFT JOIN students s ON bw.requester_guard = 'student' AND s.student_id = bw.requester_id
            LEFT JOIN users u ON bw.requester_guard <> 'student' AND u.id = bw.requester_id
            ORDER BY bw.created_at DESC, bw.id DESC
        ";

        $result = $db->query($sql);
        if (!$result) {
            return [];
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function markOverdueByDate(): void
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return;
        }

        // Mark any active borrowings past due date as overdue.
        $db->query("UPDATE borrowings SET status = 'Overdue' WHERE status = 'Borrowed' AND return_date < CURDATE()");

        // Keep book_requests in sync (best-effort).
        if (self::hasBookRequestsTable($db)) {
            $db->query("
                UPDATE book_requests br
                INNER JOIN borrowings bw ON bw.request_id = br.id
                SET br.status = 'Overdue'
                WHERE bw.status = 'Overdue' AND br.status = 'Approved'
            ");
        }

        // Apply 1-week suspension to students with overdue books (only once per overdue borrowing).
        if (self::hasColumn($db, 'suspension_applied_at')) {
            $hasStudentSusp = $db->query("SHOW COLUMNS FROM students LIKE 'suspended_until'");
            if ($hasStudentSusp && $hasStudentSusp->num_rows > 0) {
                $result = $db->query("
                    SELECT DISTINCT requester_id
                    FROM borrowings
                    WHERE requester_guard = 'student'
                      AND status = 'Overdue'
                      AND suspension_applied_at IS NULL
                ");
                if ($result) {
                    while ($r = $result->fetch_assoc()) {
                        $studentId = (int)($r['requester_id'] ?? 0);
                        if ($studentId <= 0) {
                            continue;
                        }
                        // Extend/Set suspension (best-effort).
                        \Models\Student::suspendForWeek($studentId, true);
                        $stmt = $db->prepare("UPDATE borrowings SET suspension_applied_at = NOW() WHERE requester_guard = 'student' AND requester_id = ? AND status = 'Overdue' AND suspension_applied_at IS NULL");
                        $stmt->bind_param('i', $studentId);
                        $stmt->execute();
                    }
                }
            }
        }
    }

    public static function findById(int $borrowingId): ?array
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return null;
        }

        $borrowingId = (int) $borrowingId;
        if ($borrowingId <= 0) {
            return null;
        }

        $suspSelect = self::hasColumn($db, 'suspension_applied_at') ? 'suspension_applied_at' : 'NULL AS suspension_applied_at';
        $stmt = $db->prepare("SELECT id, requester_guard, requester_id, status, {$suspSelect} FROM borrowings WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $borrowingId);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public static function applySuspensionIfNeeded(int $borrowingId): bool
    {
        $db = self::db();
        if (!self::hasTable($db) || !self::hasColumn($db, 'suspension_applied_at')) {
            return false;
        }

        $row = self::findById($borrowingId);
        if (!$row) {
            return false;
        }

        if (($row['requester_guard'] ?? '') !== 'student') {
            return false;
        }
        if (($row['status'] ?? '') !== 'Overdue') {
            return false;
        }
        if (!empty($row['suspension_applied_at'] ?? null)) {
            return true;
        }

        $studentId = (int)($row['requester_id'] ?? 0);
        if ($studentId <= 0) {
            return false;
        }

        // Apply suspension (extends if already suspended).
        $ok = \Models\Student::suspendForWeek($studentId, true);
        if (!$ok) {
            return false;
        }

        $stmt = $db->prepare('UPDATE borrowings SET suspension_applied_at = NOW() WHERE id = ? AND suspension_applied_at IS NULL');
        $stmt->bind_param('i', $borrowingId);
        $stmt->execute();
        return true;
    }

    public static function approveFromRequestId(int $requestId): bool
    {
        $db = self::db();
        if (!self::hasTable($db) || !self::hasBookRequestsTable($db)) {
            return false;
        }

        $requestId = (int) $requestId;
        if ($requestId <= 0) {
            return false;
        }

        // Idempotency: don't create duplicates for the same request.
        $stmt = $db->prepare('SELECT id FROM borrowings WHERE request_id = ? LIMIT 1');
        $stmt->bind_param('i', $requestId);
        $stmt->execute();
        $existing = $stmt->get_result()->fetch_assoc();
        if ($existing) {
            // Ensure the request is at least marked approved.
            if (self::bookRequestsHasRejectionReasonColumn($db)) {
                $stmt2 = $db->prepare("UPDATE book_requests SET status = 'Approved', rejection_reason = NULL WHERE id = ? AND status IN ('Pending', 'Approved')");
            } else {
                $stmt2 = $db->prepare("UPDATE book_requests SET status = 'Approved' WHERE id = ? AND status IN ('Pending', 'Approved')");
            }
            $stmt2->bind_param('i', $requestId);
            $stmt2->execute();
            return true;
        }

        $stmt = $db->prepare('SELECT * FROM book_requests WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $requestId);
        $stmt->execute();
        $req = $stmt->get_result()->fetch_assoc();
        if (!$req) {
            return false;
        }

        $reqStatus = (string) ($req['status'] ?? 'Pending');
        if (!in_array($reqStatus, ['Pending', 'Approved'], true)) {
            return false;
        }

        $guard = (string) ($req['requester_guard'] ?? '');
        $requesterId = (int) ($req['requester_id'] ?? 0);
        $bookId = (int) ($req['book_id'] ?? 0);
        $days = (int) ($req['days'] ?? 0);
        $borrowDate = (string) ($req['borrow_date'] ?? '');
        $returnDate = (string) ($req['return_date'] ?? '');

        if (!in_array($guard, ['student', 'admin'], true) || $requesterId <= 0 || $bookId <= 0) {
            return false;
        }
        if ($days <= 0) {
            $days = 1;
        }

        // Check available count (stored as a string in current schema).
        $stmt = $db->prepare('SELECT available FROM books WHERE book_id = ? LIMIT 1');
        $stmt->bind_param('i', $bookId);
        $stmt->execute();
        $bookRow = $stmt->get_result()->fetch_assoc();
        $available = (int) ($bookRow['available'] ?? 0);
        if ($available <= 0) {
            return false;
        }

        $db->begin_transaction();
        try {
            if (self::bookRequestsHasRejectionReasonColumn($db)) {
                $stmt = $db->prepare("UPDATE book_requests SET status = 'Approved', rejection_reason = NULL WHERE id = ? AND status IN ('Pending','Approved')");
            } else {
                $stmt = $db->prepare("UPDATE book_requests SET status = 'Approved' WHERE id = ? AND status IN ('Pending','Approved')");
            }
            $stmt->bind_param('i', $requestId);
            if (!$stmt->execute()) {
                $db->rollback();
                return false;
            }

            $stmt = $db->prepare(
                "INSERT INTO borrowings (request_id, requester_guard, requester_id, book_id, days, borrow_date, return_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Borrowed')"
            );
            $stmt->bind_param('isiiiss', $requestId, $guard, $requesterId, $bookId, $days, $borrowDate, $returnDate);
            if (!$stmt->execute()) {
                $db->rollback();
                return false;
            }

            $newAvailable = max(0, $available - 1);
            $newAvailableStr = (string) $newAvailable;
            $stmt = $db->prepare('UPDATE books SET available = ? WHERE book_id = ?');
            $stmt->bind_param('si', $newAvailableStr, $bookId);
            if (!$stmt->execute()) {
                $db->rollback();
                return false;
            }

            $db->commit();
            return true;
        } catch (\Throwable $e) {
            $db->rollback();
            return false;
        }
    }

    public static function updateStatus(int $borrowingId, string $status): bool
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return false;
        }

        $borrowingId = (int) $borrowingId;
        $status = trim($status);
        if ($borrowingId <= 0) {
            return false;
        }

        $allowed = ['Returned', 'Overdue'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $stmt = $db->prepare('SELECT id, request_id, book_id, status FROM borrowings WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $borrowingId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if (!$row) {
            return false;
        }

        $current = (string) ($row['status'] ?? 'Borrowed');
        $requestId = (int) ($row['request_id'] ?? 0);
        $bookId = (int) ($row['book_id'] ?? 0);

        if ($current === 'Returned') {
            return false;
        }
        if ($current === $status) {
            return true;
        }
        if ($status === 'Overdue' && $current !== 'Borrowed') {
            return false;
        }
        if ($status === 'Returned' && !in_array($current, ['Borrowed', 'Overdue'], true)) {
            return false;
        }

        $db->begin_transaction();
        try {
            if ($status === 'Returned') {
                $stmt = $db->prepare("UPDATE borrowings SET status = 'Returned', returned_at = NOW() WHERE id = ? AND status <> 'Returned'");
                $stmt->bind_param('i', $borrowingId);
                if (!$stmt->execute()) {
                    $db->rollback();
                    return false;
                }

                // Increment available count (best-effort).
                if ($bookId > 0) {
                    $stmt = $db->prepare('SELECT available FROM books WHERE book_id = ? LIMIT 1');
                    $stmt->bind_param('i', $bookId);
                    $stmt->execute();
                    $bookRow = $stmt->get_result()->fetch_assoc();
                    $available = (int) ($bookRow['available'] ?? 0);
                    $newAvailableStr = (string) max(0, $available + 1);
                    $stmt = $db->prepare('UPDATE books SET available = ? WHERE book_id = ?');
                    $stmt->bind_param('si', $newAvailableStr, $bookId);
                    if (!$stmt->execute()) {
                        $db->rollback();
                        return false;
                    }
                }
            } else {
                $stmt = $db->prepare("UPDATE borrowings SET status = 'Overdue' WHERE id = ? AND status = 'Borrowed'");
                $stmt->bind_param('i', $borrowingId);
                if (!$stmt->execute()) {
                    $db->rollback();
                    return false;
                }
            }

            // Sync book_requests (best-effort).
            if ($requestId > 0 && self::hasBookRequestsTable($db)) {
                $syncStatus = $status;
                $stmt = $db->prepare('UPDATE book_requests SET status = ? WHERE id = ?');
                $stmt->bind_param('si', $syncStatus, $requestId);
                $stmt->execute();
            }

            $db->commit();
            return true;
        } catch (\Throwable $e) {
            $db->rollback();
            return false;
        }
    }
}
