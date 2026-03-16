<?php

namespace Controllers;

use Core\Auth;
use Core\Controller;
use Core\Database;
use Models\Borrowing;

class DashboardController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/admin/login');
            exit;
        }

        if (Auth::role() !== 'admin') {
            header('Location: ' . BASE_URL . '/user-dashboard');
            exit;
        }

        $stats = [
            'totalBooks' => 0,
            'totalStudents' => 0,
            'activeBorrowings' => 0,
            'pendingRequests' => 0,
            'overdueReturns' => 0,
        ];

        try {
            $db = Database::connection();

            $hasBooks = $db->query("SHOW TABLES LIKE 'books'");
            if ($hasBooks && $hasBooks->num_rows > 0) {
                $res = $db->query('SELECT COUNT(*) AS c FROM books');
                $row = $res ? $res->fetch_assoc() : null;
                $stats['totalBooks'] = (int) ($row['c'] ?? 0);
            }

            $hasStudents = $db->query("SHOW TABLES LIKE 'students'");
            if ($hasStudents && $hasStudents->num_rows > 0) {
                $res = $db->query('SELECT COUNT(*) AS c FROM students');
                $row = $res ? $res->fetch_assoc() : null;
                $stats['totalStudents'] = (int) ($row['c'] ?? 0);
            }

            // Keep overdue status updated (best-effort) before counting.
            Borrowing::markOverdueByDate();

            $hasBorrowings = $db->query("SHOW TABLES LIKE 'borrowings'");
            if ($hasBorrowings && $hasBorrowings->num_rows > 0) {
                $res = $db->query("SELECT COUNT(*) AS c FROM borrowings WHERE status <> 'Returned'");
                $row = $res ? $res->fetch_assoc() : null;
                $stats['activeBorrowings'] = (int) ($row['c'] ?? 0);

                $res = $db->query("SELECT COUNT(*) AS c FROM borrowings WHERE status = 'Overdue'");
                $row = $res ? $res->fetch_assoc() : null;
                $stats['overdueReturns'] = (int) ($row['c'] ?? 0);
            }

            $hasRequests = $db->query("SHOW TABLES LIKE 'book_requests'");
            if ($hasRequests && $hasRequests->num_rows > 0) {
                $res = $db->query("SELECT COUNT(*) AS c FROM book_requests WHERE status = 'Pending'");
                $row = $res ? $res->fetch_assoc() : null;
                $stats['pendingRequests'] = (int) ($row['c'] ?? 0);
            }
        } catch (\Throwable $e) {
            // If DB isn't ready, keep default zero counts.
        }

        $this->render('dashboard', [
            'title' => 'Dashboard',
            'description' => 'Admin dashboard',
            'stats' => $stats,
        ]);
    }
}
