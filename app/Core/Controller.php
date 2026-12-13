<?php
namespace App\Core;

class Controller
{
    protected string $layout = 'admin';

    protected function view(string $view, array $data = [], ?string $layout = null): void
    {
        $data['pageTitle'] = $data['pageTitle'] ?? '';
        View::render($view, $data, $layout ?? $this->layout);
    }

    protected function redirect(string $path): void
    {
        redirect($path);
    }

    protected function input(string $key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function post(string $key, $default = null)
    {
        return $_POST[$key] ?? $default;
    }

    protected function query(string $key, $default = null)
    {
        return $_GET[$key] ?? $default;
    }

    protected function validate(array $data, array $rules): array
    {
        return Validator::validate($data, $rules);
    }

    protected function fail(array $errors, string $fallback): void
    {
        keep_old($_POST);
        flash('danger', implode('<br>', array_values($errors)));
        redirect($fallback);
    }

    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    protected function requirePost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }
    }

    protected function page(): int
    {
        return max(1, (int)($_GET['page'] ?? 1));
    }

    protected function perPage(): int
    {
        return max(5, (int)config('app.per_page', 15));
    }
}
