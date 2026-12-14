<?php
namespace App\Controllers;

use App\Core\Controller;

class MediaController extends Controller
{
    public function serve(): void
    {
        $requested = (string)($_GET['f'] ?? '');
        $uploadsBase = realpath(ROOT_PATH . '/uploads');
        $path = realpath(ROOT_PATH . '/uploads/' . ltrim($requested, '/'));
        if (!$uploadsBase || !$path || !str_starts_with($path, $uploadsBase . DIRECTORY_SEPARATOR) || !is_file($path)) {
            http_response_code(404);
            exit('Arquivo não encontrado.');
        }
        $relative = str_replace('\\', '/', substr($path, strlen($uploadsBase) + 1));
        $publicPrefixes = ['gallery/', 'site/', 'logo/', 'favicon/', 'vehicles/', 'employees/', 'testimonials/'];
        $isPublic = false;
        foreach ($publicPrefixes as $prefix) {
            if (str_starts_with($relative, $prefix)) $isPublic = true;
        }
        if (!$isPublic && !\App\Core\Auth::check()) {
            http_response_code(403);
            exit('Acesso restrito.');
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($path) ?: 'application/octet-stream';
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/vnd.microsoft.icon', 'image/x-icon', 'application/pdf'];
        if (!in_array($mime, $allowed, true)) {
            http_response_code(403);
            exit('Tipo não permitido.');
        }
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($path));
        header('Cache-Control: private, max-age=3600');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }
}
