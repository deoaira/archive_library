<?php

namespace Controllers;

use Core\Auth;
use Core\Controller;
use Core\Flash;

class ReportsController extends Controller
{
    public function index(): void
    {
        Auth::requireRole('admin', '/admin/login');
        $reports = \Models\Report::getAll();
        $this->render('reports', [
            'title' => 'Reports',
            'reports' => $reports
        ]);
    }
    public function create(): void
    {
        Auth::requireRole('admin', '/admin/login');
        
        \Models\Report::create();
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    public function delete(): void
    {
        Auth::requireRole('admin', '/admin/login');

        $id = (int) ($_POST['report_id'] ?? 0);
        if ($id <= 0) {
            Flash::set('alert', [
                'success' => false,
                'icon' => 'error',
                'title' => 'Invalid Request',
                'text' => 'Missing report id.'
            ]);
            header('Location: ' . BASE_URL . '/reports');
            exit;
        }

        $ok = \Models\Report::deleteById($id);
        Flash::set('alert', $ok ? [
            'success' => true,
            'icon' => 'success',
            'title' => 'Deleted',
            'text' => 'Report deleted successfully.'
        ] : [
            'success' => false,
            'icon' => 'error',
            'title' => 'Delete Failed',
            'text' => 'Unable to delete report.'
        ]);

        header('Location: ' . BASE_URL . '/reports');
        exit;
    }

}
