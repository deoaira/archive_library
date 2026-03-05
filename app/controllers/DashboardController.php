<?php

namespace Controllers;

use Core\Auth;
use Core\Controller;

use Models\Student;
use Services\StudentService;

class DashboardController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $service = new StudentService();
        $students = $service->all();

        $this->render('dashboard', [
            'title' => 'Dashboard',
            'description' => 'This is the dashboard page',
            'students' => $students
        ]);
    }

    public function addStudent(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'firstname' => $_POST['firstname'] ?? '',
                'lastname' => $_POST['lastname'] ?? '',
                'email' => $_POST['email'] ?? '',
                'section' => $_POST['section'] ?? '',
                'status' => $_POST['status'] ?? ''
            ];

            $service = new StudentService();
            $service->create($data);
            \Core\Flash::set('alert', [
                'success' => true,
                'icon' => 'success',
                'title' => 'Student added successfully',
                'text' => 'The student has been added successfully.'
            ]);
             header('Location: ' . BASE_URL . '/dashboard');
             exit;
        }
    }

    public function updateStudent(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $id = $_POST['student_id'];

        $data = [
            'student_id' => $id,
            'firstname' => $_POST['firstname'],
            'lastname' => $_POST['lastname'],
            'email' => $_POST['email'],
            'section' => $_POST['section'],
            'status' => $_POST['status'],
        ];

        //Student::update($id, $data);
        $service = new StudentService();
        $service->update($data);
        \Core\Flash::set('alert', [
            'success' => true,
            'icon' => 'success',
            'title' => 'Student updated successfully',
            'text' => 'The student has been updated successfully.'
        ]);
        header('Location: ' . BASE_URL . '/dashboard');
        exit;
    }

    public function deleteStudent(int $id): void
    {
        $data = [
            'student_id' => $id
        ];
        //Student::delete($id);
        $service = new StudentService();
        $service->delete($data);
        \Core\Flash::set('alert', [
            'success' => true,
            'icon' => 'success',
            'title' => 'Student deleted successfully',
            'text' => 'The student has been deleted successfully.'
        ]);
        header('Location: ' . BASE_URL . '/dashboard');
        exit;
    }
}

