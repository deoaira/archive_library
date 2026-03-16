<?php

namespace Controllers;

use Core\Auth;
use Core\Controller;
use Models\Books;

class BrowseBooksController extends Controller
{
    public function browse(): void
    {
        Auth::requireLogin('/login');

        
        if (Auth::role() === 'admin') {
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }

        $books = Books::getAll();

        $this->render('browsebooks', [
            'title' => 'Browse Books',
            'description' => 'Browse our collection of books',
            'books' => $books,
        ]);
    }
}

