<?php

namespace App\Support;

class View
{
    public static function render(string $view, array $data = [], string $layout = 'layout'): void
    {
        $viewPath = __DIR__ . '/../../resources/views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            die("View file not found: {$viewPath}");
        }

        extract($data);

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        $layoutPath = __DIR__ . '/../../resources/views/' . $layout . '.php';
        if (file_exists($layoutPath)) {
            require $layoutPath;
        } else {
            echo $content;
        }
    }
}
