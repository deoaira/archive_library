<?php

namespace Controllers;

use Core\Auth;
use Core\Controller;
use Core\Flash;
use Models\Borrowing;
use Models\Student;

class BookReturnManagementController extends Controller
{
    public function index(): void
    {
        Auth::requireRole('admin', '/admin/login');

        Borrowing::markOverdueByDate();
        $borrowings = Borrowing::getAllWithDetails();

        $this->render('bookreturnmanagement', [
            'title' => 'Book Return Management',
            'description' => 'Manage book returns',
            'borrowings' => $borrowings,
        ]);
    }

    public function updateStatus(): void
    {
        Auth::requireRole('admin', '/admin/login');

        $id = (int) ($_POST['borrowing_id'] ?? 0);
        $status = trim((string) ($_POST['status'] ?? ''));

        if ($id <= 0 || $status === '') {
            Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Invalid Request',
                'text' => 'Missing borrowing id or status.',
            ]);
            header('Location: ' . BASE_URL . '/book-return-management');
            exit;
        }

        $ok = Borrowing::updateStatus($id, $status);
        $suspApplied = false;
        if ($ok && $status === 'Overdue') {
            $suspApplied = Borrowing::applySuspensionIfNeeded($id);
        }

        if ($ok) {
            $text = 'Borrowing status updated.';
            if ($status === 'Overdue') {
                $text = $suspApplied
                    ? 'Borrowing marked overdue and the student account was suspended for 1 week.'
                    : 'Borrowing marked overdue.';
            }
            Flash::set('alert', [
                'success' => true,
                'icon' => 'success',
                'title' => 'Updated',
                'text' => $text,
            ]);
        } else {
            Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Update Failed',
                'text' => 'Could not update borrowing status. Please verify migration and book availability.',
            ]);
        }

        header('Location: ' . BASE_URL . '/book-return-management');
        exit;
    }

    public function suspendStudent(): void
    {
        Auth::requireRole('admin', '/admin/login');

        $borrowingId = (int) ($_POST['borrowing_id'] ?? 0);
        if ($borrowingId <= 0) {
            Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Invalid Request',
                'text' => 'Missing borrowing id.',
            ]);
            header('Location: ' . BASE_URL . '/book-return-management');
            exit;
        }

        $row = Borrowing::findById($borrowingId);
        if (!$row || ($row['requester_guard'] ?? '') !== 'student') {
            Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Not Applicable',
                'text' => 'Only student borrowings can be suspended.',
            ]);
            header('Location: ' . BASE_URL . '/book-return-management');
            exit;
        }

        if (($row['status'] ?? '') !== 'Overdue') {
            Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Not Overdue',
                'text' => 'Suspend is only available when the borrowing is overdue.',
            ]);
            header('Location: ' . BASE_URL . '/book-return-management');
            exit;
        }

        $studentId = (int) ($row['requester_id'] ?? 0);
        $ok = Student::suspendForWeek($studentId);
        if ($ok) {
            // Mark this borrowing as having had suspension applied (best-effort).
            Borrowing::applySuspensionIfNeeded($borrowingId);
        }

        header('Location: ' . BASE_URL . '/book-return-management');
        exit;
    }
}

