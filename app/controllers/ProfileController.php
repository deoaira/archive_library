<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Models\User; 
use Models\Student;

class ProfileController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin('/login');
        $user = Auth::user();
        $this->render('profile', [
            'title' => 'Profile',
            'description' => 'This is the profile page',
            'user' => $user
        ]);
    }
    public function save(): void
    {
        Auth::requireLogin('/login');
        
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            header('Location: ' . BASE_URL . '/profile');
            exit();
        }

        if (Auth::guard() === 'student') {
            (new Student())->update($id);
        } else {
            (new User())->update($id);
        }
        header('Location: ' . BASE_URL . '/profile');
        exit();
    }

}
