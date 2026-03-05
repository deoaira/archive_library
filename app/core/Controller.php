<?php

namespace Core;

abstract class Controller
{
    protected function render(
        string $view,
        array $data = [],
        string $layout = 'main'
    ): void {
        extract($data, EXTR_SKIP);

        // Render view
        ob_start();
        require BASE_PATH . "/views/pages/{$view}.php";
        $content = ob_get_clean();

        // Render layout
        require BASE_PATH . "/views/layouts/{$layout}.php";
    }
}
