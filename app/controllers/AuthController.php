<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Core\Flash;
use Models\User;
use Models\Student;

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

    public function showAdminLogin(): void
    {
        $this->render(
            'adminlogin',
            ['title' => 'Admin Login'],
            'auth'
        );
    }

    public function login(): void
    {
        $identifier = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!Auth::attemptStudent($identifier, $password)) {
            $student = Student::findByLogin($identifier);
            $user = User::findByEmail($identifier);
            if ($user && password_verify($password, $user['password'])) {
                Flash::set('alert', [
                    'icon'  => 'info',
                    'title' => 'Admin Account',
                    'text'  => 'Use the admin login page to sign in.'
                ]);
                header('Location: ' . BASE_URL . '/admin/login');
                exit;
            }

            if (!$student) {
                Flash::set('alert', [
                    'icon'  => 'error',
                    'title' => 'Login Failed',
                    'text'  => 'Student account not found. Check your email/username or run migration/seed to create students.'
                ]);
                header('Location: ' . BASE_URL . '/login');
                exit;
            }

            $untilRaw = (string) ($student['suspended_until'] ?? '');
            if ($untilRaw !== '') {
                $ts = strtotime($untilRaw);
                if ($ts !== false && $ts > time()) {
                    Flash::set('alert', [
                        'icon'  => 'error',
                        'title' => 'Account Suspended',
                        'text'  => 'Your account is suspended until ' . date('M d, Y h:i A', $ts) . '.',
                    ]);
                    header('Location: ' . BASE_URL . '/login');
                    exit;
                }
            }

            $hint = 'Invalid username/email or password';
            $stored = (string) ($student['password'] ?? '');
            if ($stored !== '' && strlen($stored) < 60) {
                $hint = 'Password storage looks truncated. Run migration/seed again to update students schema.';
            }

            // ✅ SET FLASH
            Flash::set('alert', [
                'icon'  => 'error',
                'title' => 'Login Failed',
                'text'  => $hint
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

        header('Location: ' . BASE_URL . '/user-dashboard');
        exit;
    }


    public function adminLogin(): void
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!Auth::attemptAdmin($email, $password, 'admin')) {
            $student = Student::findByEmail($email);
            if ($student && password_verify($password, $student['password'])) {
                Flash::set('alert', [
                    'icon'  => 'info',
                    'title' => 'Student Account',
                    'text'  => 'Use the user login page to sign in.'
                ]);

                header('Location: ' . BASE_URL . '/login');
                exit;
            }
            Flash::set('alert', [
                'icon'  => 'error',
                'title' => 'Login Failed',
                'text'  => 'Invalid admin credentials'
            ]);

            header('Location: ' . BASE_URL . '/admin/login');
            exit;
        }

        Flash::set('alert', [
            'icon'  => 'success',
            'title' => 'Welcome',
            'text'  => 'Admin login successful'
        ]);

        header('Location: ' . BASE_URL . '/dashboard');
        exit;
    }

    public function logout(): void
    {
        $role = Auth::role();
        Auth::logout();
        $target = ($role === 'admin') ? '/admin/login' : '/login';
        header('Location: ' . BASE_URL . $target);
        exit;
    }
}
