<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Models\Books;

class BookCatalogController extends Controller
{
    public function index(): void
    {
        Auth::requireRole('admin', '/admin/login');
        $books = Books::getAll();
        $this->render('bookcatalog', [
            'title' => 'Book Catalog Management',
            'description' => 'This is Book Catalog page',
            'books' => $books
        ]);
    }

    public function add(): void
    {
        Auth::requireRole('admin', '/admin/login');
        $this->render('addbook', [
            'title' => 'Add Book',
            'description' => 'Add a new book to the catalog'
        ]);
    }

    public function save(): void
    {
        Auth::requireRole('admin', '/admin/login');

        Books::create();
        header('Location: book-catalog');
    }

    public function update(): void
    {
        Auth::requireRole('admin', '/admin/login');
        $bookId = $_GET['book_id'] ?? null;

        if (!$bookId) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Please select a book to update',
                'text' => 'No book selected for update.'
            ]);
            header('Location: book-catalog');
            exit;
        }
        
        $book = Books::getBookById($bookId);

        $this->render('updatebook', [
            'title' => 'Update Book',
            'description' => 'Update book details',
            'book' => $book
        ]);
    }
    public function updateBook(): void
    {
        Auth::requireRole('admin', '/admin/login');
        $bookId = $_POST['id'] ?? null;
        
        $data = [
            'isbn' => $_POST['isbn'] ?? '',
            'title' => $_POST['title'] ?? '',
            'author' => $_POST['author'] ?? '',
            'category' => $_POST['category'] ?? '',
            'copies' => $_POST['copies'] ?? '',
            'available' => $_POST['available'] ?? '',
            'location_rack' => $_POST['location_rack'] ?? ''
        ];
        
        Books::updateBook($bookId, $data);
        header('Location: book-catalog');
    }
    public function deleteBook(): void
    {
        Auth::requireRole('admin', '/admin/login');
        $bookId = $_POST['book_id'] ?? null;

        if (!$bookId) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Please select a book to delete',
                'text' => 'No book selected for deletion.'
            ]);
            header('Location: book-catalog');
            exit;
        }
        Books::deleteBook($bookId);
        header('Location: book-catalog');
    }

}

