<?php

namespace Controllers;

use Core\Auth;
use Core\Controller;
use Models\Student;

class UserManagementController extends Controller
{
    public function index(): void
    {
        Auth::requireRole('admin', '/admin/login');

        $students = Student::getAllWithBorrowingStats();

        $this->render('usermanagement', [
            'title' => 'User Management',
            'description' => 'This is the user management page',
            'students' => $students,
        ]);
    }

    public function add(): void
    {
        Auth::requireRole('admin', '/admin/login');
        $this->render('adduser', [
            'title' => 'Add User',
            'description' => 'Add a student account',
        ]);
    }

    public function store(): void
    {
        Auth::requireRole('admin', '/admin/login');

        $ok = Student::createFromAdmin([
            'school_id' => $_POST['school_id'] ?? '',
            'firstname' => $_POST['firstname'] ?? '',
            'lastname' => $_POST['lastname'] ?? '',
            'email' => $_POST['email'] ?? '',
            'section' => $_POST['section'] ?? '',
            'password' => $_POST['password'] ?? '',
        ]);

        header('Location: ' . BASE_URL . ($ok ? '/user-management' : '/add-user'));
        exit;
    }

    public function update(): void
    {
        Auth::requireRole('admin', '/admin/login');

        $studentId = (int) ($_GET['student_id'] ?? 0);
        if ($studentId <= 0) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Please select a user to update',
                'text' => 'No user selected for update.'
            ]);
            header('Location: ' . BASE_URL . '/user-management');
            exit;
        }

        $student = Student::findById($studentId);
        if (!$student) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'User Not Found',
                'text' => 'The selected student could not be found.'
            ]);
            header('Location: ' . BASE_URL . '/user-management');
            exit;
        }

        $this->render('updateuser', [
            'title' => 'Update User',
            'description' => 'Update student details',
            'student' => $student,
        ]);
    }

    public function updateUser(): void
    {
        Auth::requireRole('admin', '/admin/login');

        $studentId = (int) ($_POST['student_id'] ?? 0);
        if ($studentId <= 0) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Invalid User',
                'text' => 'Missing student id.'
            ]);
            header('Location: ' . BASE_URL . '/user-management');
            exit;
        }

        $ok = Student::updateFromAdmin($studentId, [
            'school_id' => $_POST['school_id'] ?? '',
            'firstname' => $_POST['firstname'] ?? '',
            'lastname' => $_POST['lastname'] ?? '',
            'email' => $_POST['email'] ?? '',
            'section' => $_POST['section'] ?? '',
            'password' => $_POST['password'] ?? '',
        ], $_FILES);

        header('Location: ' . BASE_URL . ($ok ? '/user-management' : '/update-user?student_id=' . $studentId));
        exit;
    }

    public function delete(): void
    {
        Auth::requireRole('admin', '/admin/login');

        $studentId = (int) ($_POST['student_id'] ?? 0);
        if ($studentId <= 0) {
            \Core\Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Invalid User',
                'text' => 'Missing student id.'
            ]);
            header('Location: ' . BASE_URL . '/user-management');
            exit;
        }

        Student::deleteById($studentId);
        header('Location: ' . BASE_URL . '/user-management');
        exit;
    }
}
