<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Audit;
use App\Core\Database;
use App\Models\Commission;
use App\Models\Employee;

class CommissionController extends AdminController
{
    protected string $module = 'commissions';

    public const STATUSES = ['pendente' => 'Pendente', 'paga' => 'Paga', 'cancelada' => 'Cancelada'];

    public function index(): void
    {
        $status = (string)$this->query('status', '');
        $mechanicId = (int)$this->query('mecanico', 0);
        $result = Commission::searchPaginated($this->page(), $this->perPage(), $status, $mechanicId);
        $this->view('commissions/index', [
            'pageTitle' => 'Comissões',
            'result' => $result,
            'status' => $status,
            'mechanicId' => $mechanicId,
            'statuses' => self::STATUSES,
            'mechanics' => Employee::mechanicOptions(),
            'totals' => [
                'pendente' => (float)Database::value("SELECT COALESCE(SUM(amount),0) FROM commissions WHERE status = 'pendente'"),
                'paga' => (float)Database::value("SELECT COALESCE(SUM(amount),0) FROM commissions WHERE status = 'paga'"),
                'mes' => (float)Database::value("SELECT COALESCE(SUM(amount),0) FROM commissions WHERE status IN ('pendente','paga') AND created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')"),
            ],
        ]);
    }

    public function pay(string $id): void
    {
        $this->requirePost();
        $commission = Commission::find((int)$id);
        if (!$commission) {
            flash('danger', 'Comissão não encontrada.');
            $this->redirect('admin/comissoes');
        }
        if ($commission['status'] !== 'pendente') {
            flash('danger', 'Somente comissões pendentes podem ser pagas.');
            $this->redirect('admin/comissoes');
        }
        Commission::updateRow((int)$id, ['status' => 'paga', 'paid_at' => now_db()]);
        Audit::log('pagar', 'commissions', (int)$id, 'Comissão paga: ' . money($commission['amount']));
        flash('success', 'Comissão de ' . money($commission['amount']) . ' marcada como paga.');
        $this->redirect('admin/comissoes');
    }

    public function payAll(): void
    {
        $this->requirePost();
        $ids = array_map('intval', (array)$this->post('ids', []));
        $ids = array_values(array_filter($ids, fn($v) => $v > 0));
        if (!$ids) {
            flash('danger', 'Selecione ao menos uma comissão.');
            $this->redirect('admin/comissoes');
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $total = (float)Database::value("SELECT COALESCE(SUM(amount),0) FROM commissions WHERE status = 'pendente' AND id IN ($placeholders)", $ids);
        Database::run(
            "UPDATE commissions SET status = 'paga', paid_at = NOW() WHERE status = 'pendente' AND id IN ($placeholders)",
            $ids
        );
        Audit::log('pagar_lote', 'commissions', null, 'Comissões pagas em lote: ' . money($total));
        flash('success', count($ids) . ' comissão(ões) marcadas como pagas. Total: ' . money($total) . '.');
        $this->redirect('admin/comissoes');
    }
}
