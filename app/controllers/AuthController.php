<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Core\Flash;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->render(
            'login',
            ['title' => 'Login'],
            'auth' // 👈 layout name
        );
    }


    public function login(): void
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!Auth::attempt($email, $password)) {

            // ✅ SET FLASH
            Flash::set('alert', [
                'icon'  => 'error',
                'title' => 'Login Failed',
                'text'  => 'Invalid email or password'
            ]);

            // ✅ REDIRECT (NOT render)
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // success
        Flash::set('alert', [
            'icon'  => 'success',
            'title' => 'Welcome',
            'text'  => 'Login successful'
        ]);

        header('Location: ' . BASE_URL . '/dashboard');
        exit;
    }


    public function logout(): void
    {
        Auth::logout();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}
