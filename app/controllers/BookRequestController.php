<?php

namespace Controllers;

use Core\Auth;
use Core\Controller;
use Core\Flash;
use Models\BookRequest;
use Models\Borrowing;

class BookRequestController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin('/login');

        $adminRequests = [];
        if (Auth::role() === 'admin') {
            $adminRequests = BookRequest::getAllWithDetails();
        }

        $requests = $_SESSION['book_requests'] ?? [];
        $days = $_SESSION['book_request_days'] ?? null;
        $borrowDate = $_SESSION['book_request_borrow_date'] ?? null;
        $returnDate = $_SESSION['book_request_return_date'] ?? null;

        $this->render('bookrequest', [
            'title' => 'Book Request',
            'description' => 'Request a book from the catalog',
            'adminRequests' => $adminRequests,
            'requests' => $requests,
            'days' => $days,
            'borrowDate' => $borrowDate,
            'returnDate' => $returnDate,
        ]);
    }

    public function submit(): void
    {
        Auth::requireLogin('/login');

        if (Auth::role() === 'admin') {
            http_response_code(403);
            exit('Forbidden');
        }

        if (($_POST['accept_terms'] ?? '') !== '1') {
            Flash::set('alert', [
                'icon' => 'error',
                'title' => 'Terms Required',
                'text' => 'Please accept the Terms & Conditions to submit a request.'
            ]);
            header('Location: ' . BASE_URL . '/browse-books');
            exit;
        }

        $requestsJson = $_POST['requests_json'] ?? '[]';
        $decoded = json_decode($requestsJson, true);
        if (!is_array($decoded)) {
            $decoded = [];
        }

        $requests = [];
        foreach ($decoded as $item) {
            if (!is_array($item)) {
                continue;
            }

            $bookId = $item['book_id'] ?? null;
            $title = $item['title'] ?? '';

            if (!is_numeric($bookId)) {
                continue;
            }

            $requests[] = [
                'book_id' => (int) $bookId,
                'title' => (string) $title,
            ];
        }

        if (count($requests) === 0) {
            Flash::set('alert', [
                'icon' => 'error',
                'title' => 'No Books Selected',
                'text' => 'Please select at least one book to request.'
            ]);
            header('Location: ' . BASE_URL . '/browse-books');
            exit;
        }

        $days = (int) ($_POST['days'] ?? 1);
        if ($days < 1 || $days > 7) {
            $days = 1;
        }

        $_SESSION['book_requests'] = $requests;
        $_SESSION['book_request_days'] = $days;
        $now = new \DateTimeImmutable('now');
        $borrowDate = $now->format('Y-m-d');
        $returnDate = $now->modify('+' . $days . ' day')->format('Y-m-d');
        $_SESSION['book_request_borrow_date'] = $borrowDate;
        $_SESSION['book_request_return_date'] = $returnDate;

        $bookIds = array_map(static function ($r) {
            return (int) ($r['book_id'] ?? 0);
        }, $requests);

        $ok = BookRequest::createMany((string) Auth::guard(), (int) Auth::id(), $bookIds, $days, $borrowDate, $returnDate);

        if ($ok) {
            Flash::set('alert', [
                'icon' => 'success',
                'title' => 'Request Submitted',
                'text' => 'Your book request has been submitted.'
            ]);
        } else {
            Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Request Not Saved',
                'text' => 'Your request was submitted, but it was not saved to the database. Please run migration and try again.'
            ]);
        }

        header('Location: ' . BASE_URL . '/track-books');
        exit;
    }

    public function updateStatus(): void
    {
        Auth::requireRole('admin', '/admin/login');

        $id = (int) ($_POST['request_id'] ?? 0);
        $status = trim((string) ($_POST['status'] ?? ''));
        $reason = trim((string) ($_POST['reason'] ?? ''));

        if ($id <= 0 || $status === '') {
            Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Invalid Request',
                'text' => 'Missing request id or status.'
            ]);
            header('Location: ' . BASE_URL . '/book-request');
            exit;
        }

        if ($status === 'Approved') {
            if (!Borrowing::isReady()) {
                Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Migration Required',
                    'text' => 'Borrowing table is missing. Run migration then try approving again.'
                ]);
            } else {
                $ok = Borrowing::approveFromRequestId($id);
                Flash::set('alert', $ok ? [
                    'success' => true,
                    'icon' => 'success',
                    'title' => 'Updated',
                    'text' => 'Request approved and added to borrowing list.'
                ] : [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Update Failed',
                    'text' => 'Unable to approve. The book may be out of stock (Available = 0) or the request is no longer pending.'
                ]);
            }
        } elseif ($status === 'Rejected') {
            if (!BookRequest::supportsRejectionReasons()) {
                Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Migration Required',
                    'text' => 'Rejection reason column is missing. Run migration then try rejecting again.'
                ]);
            } elseif ($reason === '' || !in_array($reason, BookRequest::allowedRejectionReasons(), true)) {
                Flash::set('alert', [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Invalid Reason',
                    'text' => 'Please select a valid rejection reason.'
                ]);
            } else {
                $ok = BookRequest::rejectWithReason($id, $reason);
                Flash::set('alert', $ok ? [
                    'success' => true,
                    'icon' => 'success',
                    'title' => 'Updated',
                    'text' => 'Request rejected with reason.'
                ] : [
                    'success' => false,
                    'icon' => 'error',
                    'title' => 'Update Failed',
                    'text' => 'Unable to reject. Only Pending requests can be rejected.'
                ]);
            }
        } else {
            $ok = BookRequest::updateStatus($id, $status);
            Flash::set('alert', $ok ? [
                'success' => true,
                'icon' => 'success',
                'title' => 'Updated',
                'text' => 'Request status updated.'
            ] : [
                'success' => false,
                'icon' => 'error',
                'title' => 'Update Failed',
                'text' => 'Unable to update request status.'
            ]);
        }

        header('Location: ' . BASE_URL . '/book-request');
        exit;
    }
}
