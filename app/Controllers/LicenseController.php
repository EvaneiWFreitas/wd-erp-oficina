<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\License;

class LicenseController extends Controller
{
    public function blocked(): void
    {
        $status = License::status();
        if ($status['valid']) {
            Auth::requireLogin();
            redirect('admin/licenca');
        }
        $this->view('license/blocked', [
            'pageTitle' => 'Sistema bloqueado',
            'status' => $status,
            'installId' => License::installId(),
            'isAdmin' => Auth::check() && Auth::isAdmin(),
        ], 'blocked');
    }

    public function activate(): void
    {
        Auth::requireAdmin();
        $this->requirePost();
        $key = trim((string)$this->post('license_key', ''));
        if ($key === '') {
            flash('danger', 'Informe a chave de ativação.');
            redirect('licenca');
        }
        $result = License::activate($key, Auth::id());
        if ($result['ok']) {
            flash('success', $result['message']);
            redirect('admin/licenca');
        }
        flash('danger', $result['message']);
        redirect('licenca');
    }

    public function panel(): void
    {
        Auth::requireAdmin();
        $generatedKey = null;
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            $action = $this->post('action');
            if ($action === 'gerar') {
                $type = (string)$this->post('type', '30');
                try {
                    $generatedKey = License::generateKey($type);
                    Database::insert('license_history', [
                        'action' => 'chave_gerada',
                        'details' => 'Chave gerada para licença ' . License::typeLabel($type) . '.',
                        'user_id' => Auth::id(),
                    ]);
                    \App\Core\Audit::log('licenca_chave_gerada', 'license', null, $type);
                    flash('success', 'Chave gerada. Copie e ative abaixo.');
                } catch (\Throwable $e) {
                    flash('danger', 'Erro ao gerar chave: ' . $e->getMessage());
                }
            } elseif ($action === 'prorrogar') {
                $days = (int)$this->post('days', 0);
                if ($days <= 0 || $days > 3650) {
                    flash('danger', 'Informe um período válido entre 1 e 3650 dias.');
                } else {
                    try {
                        License::extend($days, Auth::id());
                        flash('success', 'Licença prorrogada por ' . $days . ' dia(s).');
                        \App\Core\Audit::log('licenca_prorrogada', 'license', null, $days . ' dias');
                    } catch (\Throwable $e) {
                        flash('danger', 'Falha ao prorrogar: ' . $e->getMessage());
                    }
                }
            }
        }
        $status = License::status();
        $licenses = Database::all('SELECT l.*, u.name AS user_name FROM licenses l LEFT JOIN users u ON u.id = l.activated_by ORDER BY l.id DESC LIMIT 50');
        $history = Database::all('SELECT h.*, u.name AS user_name FROM license_history h LEFT JOIN users u ON u.id = h.user_id ORDER BY h.id DESC LIMIT 50');
        $this->view('license/panel', [
            'pageTitle' => 'Licenciamento',
            'status' => $status,
            'installId' => License::installId(),
            'licenses' => $licenses,
            'history' => $history,
            'generatedKey' => $generatedKey,
            'types' => License::TYPES,
        ]);
    }
}
