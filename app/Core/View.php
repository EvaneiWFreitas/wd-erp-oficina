<?php
namespace App\Core;

class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'admin'): void
    {
        $file = ROOT_PATH . '/app/Views/' . str_replace('.', '/', $view) . '.php';
        if (!is_file($file)) {
            http_response_code(500);
            echo 'View não encontrada: ' . e($view);
            return;
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        $content = ob_get_clean();
        if ($layout === null) {
            echo $content;
            return;
        }
        $layoutFile = ROOT_PATH . '/app/Views/layouts/' . $layout . '.php';
        require $layoutFile;
    }
}
