<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Database;
use App\Services\BackupService;

class BackupController extends AdminController
{
    protected string $module = 'backup';

    public function index(): void
    {
        $backups = Database::all(
            'SELECT b.*, u.name AS user_name FROM backups b LEFT JOIN users u ON u.id = b.user_id ORDER BY b.id DESC'
        );
        $this->view('backup/index', [
            'pageTitle' => 'Backup',
            'backups' => $backups,
            'directory' => BackupService::directory(),
        ]);
    }

    public function create(): void
    {
        $this->requirePost();
        try {
            $filename = BackupService::create(Auth::id());
            flash('success', 'Backup gerado com sucesso: ' . $filename);
        } catch (\Throwable $e) {
            flash('danger', 'Falha ao gerar backup: ' . $e->getMessage());
        }
        $this->redirect('admin/backup');
    }

    public function download(string $id): void
    {
        $row = Database::first('SELECT * FROM backups WHERE id = ?', [(int)$id]);
        if (!$row) {
            flash('danger', 'Backup não encontrado.');
            $this->redirect('admin/backup');
        }
        $path = BackupService::safePath($row['filename']);
        if (!is_file($path)) {
            flash('danger', 'Arquivo de backup não encontrado no disco.');
            $this->redirect('admin/backup');
        }
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($row['filename']) . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    public function restore(string $id): void
    {
        $this->requirePost();
        $row = Database::first('SELECT * FROM backups WHERE id = ?', [(int)$id]);
        if (!$row) {
            flash('danger', 'Backup não encontrado.');
            $this->redirect('admin/backup');
        }
        try {
            BackupService::restore($row['filename'], Auth::id());
            flash('success', 'Backup restaurado. Verifique os dados e faça login novamente se necessário.');
        } catch (\Throwable $e) {
            flash('danger', 'Falha ao restaurar: ' . $e->getMessage());
        }
        $this->redirect('admin/backup');
    }

    public function destroy(string $id): void
    {
        $this->requirePost();
        $row = Database::first('SELECT * FROM backups WHERE id = ?', [(int)$id]);
        if ($row) {
            BackupService::delete($row['filename']);
            Audit::log('excluir', 'backup', (int)$id, 'Backup excluído: ' . $row['filename']);
            flash('success', 'Backup excluído.');
        }
        $this->redirect('admin/backup');
    }
}
