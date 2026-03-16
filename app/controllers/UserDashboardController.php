<?php

namespace Controllers;

use Core\Auth;
use Core\Controller;
use Core\Database;
use Models\Borrowing;

class UserDashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin('/login');

        if (Auth::role() === 'admin') {
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }

        $stats = [
            'borrowedBooks' => 0,
            'pendingRequests' => 0,
            'overdueBooks' => 0,
            'totalRequests' => 0,
        ];

        $guard = (string) (Auth::guard() ?? 'student');
        $id = (int) (Auth::id() ?? 0);

        try {
            $db = Database::connection();

            // Keep overdue status updated (best-effort) before counting.
            Borrowing::markOverdueByDate();

            $hasBorrowings = $db->query("SHOW TABLES LIKE 'borrowings'");
            if ($hasBorrowings && $hasBorrowings->num_rows > 0 && $id > 0) {
                $stmt = $db->prepare("SELECT COUNT(*) AS c FROM borrowings WHERE requester_guard = ? AND requester_id = ? AND status = 'Borrowed'");
                $stmt->bind_param('si', $guard, $id);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();
                $stats['borrowedBooks'] = (int) ($row['c'] ?? 0);

                $stmt = $db->prepare("SELECT COUNT(*) AS c FROM borrowings WHERE requester_guard = ? AND requester_id = ? AND status = 'Overdue'");
                $stmt->bind_param('si', $guard, $id);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();
                $stats['overdueBooks'] = (int) ($row['c'] ?? 0);
            }

            $hasRequests = $db->query("SHOW TABLES LIKE 'book_requests'");
            if ($hasRequests && $hasRequests->num_rows > 0 && $id > 0) {
                $stmt = $db->prepare("SELECT COUNT(*) AS c FROM book_requests WHERE requester_guard = ? AND requester_id = ? AND status = 'Pending'");
                $stmt->bind_param('si', $guard, $id);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();
                $stats['pendingRequests'] = (int) ($row['c'] ?? 0);

                $stmt = $db->prepare("SELECT COUNT(*) AS c FROM book_requests WHERE requester_guard = ? AND requester_id = ?");
                $stmt->bind_param('si', $guard, $id);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();
                $stats['totalRequests'] = (int) ($row['c'] ?? 0);
            }
        } catch (\Throwable $e) {
            // If DB isn't ready, keep default zero counts.
        }

        $this->render('userdashboard', [
            'title' => 'User Dashboard',
            'description' => 'This is the user dashboard page',
            'stats' => $stats,
        ]);
    }
}
