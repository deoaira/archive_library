<?php

namespace Models;

use Core\Model;

class BookRequest extends Model
{
    protected static function hasTable($db): bool
    {
        $result = $db->query("SHOW TABLES LIKE 'book_requests'");
        return (bool) ($result && $result->num_rows > 0);
    }

    protected static function hasRejectionReasonColumn($db): bool
    {
        $result = $db->query("SHOW COLUMNS FROM book_requests LIKE 'rejection_reason'");
        return (bool) ($result && $result->num_rows > 0);
    }

    public static function allowedRejectionReasons(): array
    {
        return [
            'Out of stock',
            'Book reserved',
            'Invalid request',
        ];
    }

    public static function supportsRejectionReasons(): bool
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return false;
        }
        return self::hasRejectionReasonColumn($db);
    }

    public static function createMany(
        string $requesterGuard,
        int $requesterId,
        array $bookIds,
        int $days,
        string $borrowDate,
        string $returnDate
    ): bool {
        $db = self::db();

        if (!self::hasTable($db)) {
            return false;
        }

        $guard = trim($requesterGuard);
        if (!in_array($guard, ['student', 'admin'], true)) {
            return false;
        }
        if ($requesterId <= 0) {
            return false;
        }

        $days = max(1, min(7, (int) $days));
        $borrowDate = trim($borrowDate);
        $returnDate = trim($returnDate);

        $ids = array_values(array_unique(array_filter(array_map('intval', $bookIds), static function ($v) {
            return $v > 0;
        })));

        if (count($ids) === 0) {
            return false;
        }

        $stmt = $db->prepare(
            "INSERT INTO book_requests (requester_guard, requester_id, book_id, days, borrow_date, return_date, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')"
        );

        $ok = true;
        foreach ($ids as $bookId) {
            $stmt->bind_param('siiiss', $guard, $requesterId, $bookId, $days, $borrowDate, $returnDate);
            if (!$stmt->execute()) {
                $ok = false;
            }
        }

        return $ok;
    }

    public static function getAllWithDetails(): array
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return [];
        }

        $reasonSelect = self::hasRejectionReasonColumn($db) ? 'br.rejection_reason' : 'NULL AS rejection_reason';

        $sql = "
            SELECT
              br.id,
              br.requester_guard,
              br.requester_id,
              br.book_id,
              br.days,
              br.borrow_date,
              br.return_date,
              br.status,
              {$reasonSelect},
              br.created_at,
              b.title AS book_title,
              b.book_banner_image,
              CASE
                WHEN br.requester_guard = 'student' THEN CONCAT(COALESCE(s.firstname,''), ' ', COALESCE(s.lastname,''))
                ELSE COALESCE(CONCAT(COALESCE(u.firstname,''), ' ', COALESCE(u.lastname,'')), u.name, '')
              END AS requester_name,
              CASE
                WHEN br.requester_guard = 'student' THEN s.email
                ELSE u.email
              END AS requester_email
            FROM book_requests br
            LEFT JOIN books b ON b.book_id = br.book_id
            LEFT JOIN students s ON br.requester_guard = 'student' AND s.student_id = br.requester_id
            LEFT JOIN users u ON br.requester_guard <> 'student' AND u.id = br.requester_id
            ORDER BY br.created_at DESC, br.id DESC
        ";

        $result = $db->query($sql);
        if (!$result) {
            return [];
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function getAllForRequesterWithBookDetails(string $guard, int $requesterId): array
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return [];
        }

        $guard = trim($guard);
        $requesterId = (int) $requesterId;
        if (!in_array($guard, ['student', 'admin'], true) || $requesterId <= 0) {
            return [];
        }

        $reasonSelect = self::hasRejectionReasonColumn($db) ? 'br.rejection_reason' : 'NULL AS rejection_reason';

        $sql = "
            SELECT
              br.id,
              br.book_id,
              br.days,
              br.borrow_date,
              br.return_date,
              br.status,
              {$reasonSelect},
              br.created_at,
              b.title AS book_title,
              b.book_banner_image
            FROM book_requests br
            LEFT JOIN books b ON b.book_id = br.book_id
            WHERE br.requester_guard = ? AND br.requester_id = ?
            ORDER BY br.created_at DESC, br.id DESC
        ";

        $stmt = $db->prepare($sql);
        $stmt->bind_param('si', $guard, $requesterId);
        $stmt->execute();
        $result = $stmt->get_result();
        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function getStatusMapForRequester(string $guard, int $requesterId, array $bookIds): array
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return [];
        }

        $guard = trim($guard);
        if (!in_array($guard, ['student', 'admin'], true) || $requesterId <= 0) {
            return [];
        }

        $ids = array_values(array_unique(array_filter(array_map('intval', $bookIds), static function ($v) {
            return $v > 0;
        })));
        if (count($ids) === 0) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types = 'si' . str_repeat('i', count($ids));

        $stmt = $db->prepare(
            "SELECT book_id, status FROM book_requests WHERE requester_guard = ? AND requester_id = ? AND book_id IN ($placeholders) ORDER BY created_at DESC, id DESC"
        );

        $guardParam = $guard;
        $requesterIdParam = $requesterId;
        $params = [$types, &$guardParam, &$requesterIdParam];
        foreach ($ids as $k => $v) {
            $params[] = &$ids[$k];
        }
        call_user_func_array([$stmt, 'bind_param'], $params);
        $stmt->execute();

        $result = $stmt->get_result();
        $map = [];
        while ($row = $result->fetch_assoc()) {
            $bookId = (int) ($row['book_id'] ?? 0);
            if ($bookId <= 0 || isset($map[$bookId])) {
                continue;
            }
            $map[$bookId] = (string) ($row['status'] ?? 'Pending');
        }

        return $map;
    }

    public static function getStatusAndReasonMapForRequester(string $guard, int $requesterId, array $bookIds): array
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return [];
        }

        $guard = trim($guard);
        if (!in_array($guard, ['student', 'admin'], true) || $requesterId <= 0) {
            return [];
        }

        $ids = array_values(array_unique(array_filter(array_map('intval', $bookIds), static function ($v) {
            return $v > 0;
        })));
        if (count($ids) === 0) {
            return [];
        }

        $reasonSelect = self::hasRejectionReasonColumn($db) ? 'rejection_reason' : 'NULL AS rejection_reason';

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types = 'si' . str_repeat('i', count($ids));

        $stmt = $db->prepare(
            "SELECT book_id, status, {$reasonSelect} FROM book_requests WHERE requester_guard = ? AND requester_id = ? AND book_id IN ($placeholders) ORDER BY created_at DESC, id DESC"
        );

        $guardParam = $guard;
        $requesterIdParam = $requesterId;
        $params = [$types, &$guardParam, &$requesterIdParam];
        foreach ($ids as $k => $v) {
            $params[] = &$ids[$k];
        }
        call_user_func_array([$stmt, 'bind_param'], $params);
        $stmt->execute();

        $result = $stmt->get_result();
        $map = [];
        while ($row = $result->fetch_assoc()) {
            $bookId = (int) ($row['book_id'] ?? 0);
            if ($bookId <= 0 || isset($map[$bookId])) {
                continue;
            }
            $map[$bookId] = [
                'status' => (string) ($row['status'] ?? 'Pending'),
                'reason' => (string) ($row['rejection_reason'] ?? ''),
            ];
        }

        return $map;
    }

    public static function rejectWithReason(int $id, string $reason): bool
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return false;
        }

        if (!self::hasRejectionReasonColumn($db)) {
            return false;
        }

        $reason = trim($reason);
        if (!in_array($reason, self::allowedRejectionReasons(), true)) {
            return false;
        }

        $id = (int) $id;
        if ($id <= 0) {
            return false;
        }

        $stmt = $db->prepare("UPDATE book_requests SET status = 'Rejected', rejection_reason = ? WHERE id = ? AND status = 'Pending'");
        $stmt->bind_param('si', $reason, $id);
        if (!$stmt->execute()) {
            return false;
        }

        return $stmt->affected_rows > 0;
    }

    public static function updateStatus(int $id, string $status): bool
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return false;
        }

        $allowed = ['Pending', 'Approved', 'Rejected', 'Returned', 'Overdue'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        // If setting a non-rejected status, clear any existing rejection reason (when column exists).
        if ($status !== 'Rejected' && self::hasRejectionReasonColumn($db)) {
            $stmt = $db->prepare('UPDATE book_requests SET status = ?, rejection_reason = NULL WHERE id = ?');
        } else {
            $stmt = $db->prepare('UPDATE book_requests SET status = ? WHERE id = ?');
        }
        $stmt->bind_param('si', $status, $id);
        return (bool) $stmt->execute();
    }

    public static function updateStatusIfCurrentIn(int $id, string $newStatus, array $allowedCurrent): bool
    {
        $db = self::db();
        if (!self::hasTable($db)) {
            return false;
        }

        $newStatus = trim($newStatus);
        $allowed = ['Pending', 'Approved', 'Rejected', 'Returned', 'Overdue'];
        if (!in_array($newStatus, $allowed, true)) {
            return false;
        }

        $allowedCurrent = array_values(array_filter(array_map('strval', $allowedCurrent), static function ($v) {
            return $v !== '';
        }));
        if (count($allowedCurrent) === 0) {
            return false;
        }

        $placeholders = implode(',', array_fill(0, count($allowedCurrent), '?'));
        $types = 'si' . str_repeat('s', count($allowedCurrent));

        if ($newStatus !== 'Rejected' && self::hasRejectionReasonColumn($db)) {
            $stmt = $db->prepare("UPDATE book_requests SET status = ?, rejection_reason = NULL WHERE id = ? AND status IN ($placeholders)");
        } else {
            $stmt = $db->prepare("UPDATE book_requests SET status = ? WHERE id = ? AND status IN ($placeholders)");
        }
        $params = [$types, &$newStatus, &$id];
        foreach ($allowedCurrent as $k => $v) {
            $params[] = &$allowedCurrent[$k];
        }
        call_user_func_array([$stmt, 'bind_param'], $params);

        if (!$stmt->execute()) {
            return false;
        }

        return $stmt->affected_rows > 0;
    }
}
