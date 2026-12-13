<?php
namespace App\Core;

class CSRF
{
    public static function token(): string
    {
        return csrf_token();
    }

    public static function validate(?string $token = null): bool
    {
        $token = $token ?? ($_POST['csrf_token'] ?? '');
        return is_string($token) && $token !== '' && hash_equals($_SESSION['_csrf'] ?? '', $token);
    }

    public static function enforce(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !self::validate()) {
            http_response_code(419);
            echo '<!doctype html><html><body style="font-family:system-ui;padding:40px"><h1>419 - Sessão expirada</h1><p>Token de segurança inválido. <a href="' . e(url('login')) . '">Voltar ao login</a>.</p></body></html>';
            exit;
        }
    }
}
