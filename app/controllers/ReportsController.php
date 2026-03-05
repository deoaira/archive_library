<?php

namespace Controllers;

use Core\Controller;

class ReportsController extends Controller
{
    public function index(): void
    {
        $reports = \Models\Report::getAll();
        $this->render('reports', [
            'title' => 'Reports',
            'reports' => $reports
        ]);
    }
    public function create(): void
    {
        
        \Models\Report::create();
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

}
