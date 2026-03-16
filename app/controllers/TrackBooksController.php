<?php

namespace Controllers;

use Core\Auth;
use Core\Controller;
use Models\Books;
use Models\BookRequest;

class TrackBooksController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin('/login');

        // Track Books is for student users.
        if (Auth::role() === 'admin') {
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }

        $dbRequests = BookRequest::getAllForRequesterWithBookDetails((string) Auth::guard(), (int) Auth::id());

        // Backward-compat fallback if migration/table isn't present yet.
        $requests = $dbRequests;
        $useLegacySession = empty($dbRequests);
        if ($useLegacySession) {
            $requests = $_SESSION['book_requests'] ?? [];
        }

        $this->render('trackbooks', [
            'title' => 'Track Books',
            'description' => 'Track your requested books',
            'requests' => $requests,
            'useLegacySession' => $useLegacySession,
            'legacyBorrowDate' => $_SESSION['book_request_borrow_date'] ?? null,
            'legacyReturnDate' => $_SESSION['book_request_return_date'] ?? null,
            'legacyDays' => $_SESSION['book_request_days'] ?? null,
        ]);
    }
}
