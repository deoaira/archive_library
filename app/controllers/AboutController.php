<?php

namespace Controllers;

use Core\Controller;

class AboutController extends Controller
{
    public function index(): void
    {
        $this->render('about', [
            'title' => 'About',
            'description' => 'This is the about page'
        ]);
    }
}

