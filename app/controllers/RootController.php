<?php

namespace Controllers;

use Core\Auth;
use Core\Controller;

class RootController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        header('Location: ' . BASE_URL . '/dashboard');
        exit;
    }
}

