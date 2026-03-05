<?php
namespace Models;

use Core\Env;
use Core\Model;
use Services\StudentService;

class Student extends Model
{
    public function __construct(
        public int $id,
        public string $firstname,
        public string $lastname,
        public string $email,
        public string $section,
        public string $status
    ) {}

    public static function getAll(): array
    {
        $source = Env::get('DATA_SOURCE', 'db');

        if ($source === 'api') {
            $service = new StudentService();
            $data = $service->all();
            return array_map(fn($item) => new self(
                id: $item['student_id'],
                firstname: $item['firstname'],
                lastname: $item['lastname'],
                email: $item['email'],
                section: $item['section'],
                status: $item['status']
            ), $data);
        }
        $db = self::db();

        $result = $db->query('SELECT * FROM students');
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public static function create(): void
    {
        $db = self::db();
        $firstname = $_POST['firstname'] ?? '';
        $lastname = $_POST['lastname'] ?? '';
        $email = $_POST['email'] ?? '';
        $section = $_POST['section'] ?? '';
        $status = $_POST['status'] ?? '';
        $stmt = $db->prepare('INSERT INTO students (firstname, lastname, email, section, status) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $firstname, $lastname, $email, $section, $status);
        
        if ($stmt->execute()) {
            \Core\Flash::set('alert', [
                'icon' => 'success',
                'title' => 'Success',
                'text' => 'Student added successfully'
            ]);
        } else {
            \Core\Flash::set('alert', [
                'icon' => 'error',
                'title' => 'Error',
                'text' => 'Failed to add student'
            ]);
        }

    }
   public static function update(int $id, array $data): void
    {
        $db = self::db();
        $stmt = $db->prepare('UPDATE students SET firstname = ?, lastname = ?, email = ?, section = ?, status = ? WHERE student_id = ?');
        $stmt->bind_param('sssssi', $data['firstname'], $data['lastname'], $data['email'], $data['section'], $data['status'], $id);
        if ($stmt->execute()) {
            \Core\Flash::set('alert', [
                'icon' => 'success',
                'title' => 'Updated',
                'text' => 'Student updated successfully'
            ]);
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        } else {
            \Core\Flash::set('alert', [
                'icon' => 'error',
                'title' => 'Error',
                'text' => 'Failed to update student'
            ]);
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
    }
    public static function delete(int $id): void
    {
        $db = self::db();
        $stmt = $db->prepare('DELETE FROM students WHERE student_id = ?');
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            \Core\Flash::set('alert', [
                'icon' => 'success',
                'title' => 'Deleted',
                'text' => 'Student deleted successfully'
            ]);
        } else {
            \Core\Flash::set('alert', [
                'icon' => 'error',
                'title' => 'Error',
                'text' => 'Failed to delete student'
            ]);
        }
    }
}
