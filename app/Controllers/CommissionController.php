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

    public function show(string $id): void
    {
        $commission = Database::first(
            'SELECT cm.*, e.name AS mechanic_name, e.specialty AS mechanic_specialty, wo.number AS os_number, wo.status AS os_status
             FROM commissions cm
             LEFT JOIN employees e ON e.id = cm.mechanic_id
             LEFT JOIN work_orders wo ON wo.id = cm.work_order_id
             WHERE cm.id = ?',
            [(int)$id]
        );
        if (!$commission) {
            flash('danger', 'Comissão não encontrada.');
            $this->redirect('admin/comissoes');
        }
        $this->view('commissions/show', [
            'pageTitle' => 'Comissão #' . $commission['id'],
            'commission' => $commission,
            'statuses' => self::STATUSES,
        ]);
    }

    public function destroy(string $id): void
    {
        $this->requirePost();
        $commission = Commission::find((int)$id);
        if (!$commission) {
            flash('danger', 'Comissão não encontrada.');
            $this->redirect('admin/comissoes');
        }
        Commission::deleteRow((int)$id);
        Audit::log('excluir', 'commissions', (int)$id, 'Comissão excluída (' . $commission['status'] . '): ' . money($commission['amount']));
        flash('success', 'Comissão excluída.');
        $this->redirect('admin/comissoes');
    }

    public function edit(string $id): void
    {
        $commission = Commission::find((int)$id);
        if (!$commission) {
            flash('danger', 'Comissão não encontrada.');
            $this->redirect('admin/comissoes');
        }
        $this->view('commissions/form', [
            'pageTitle' => 'Editar comissão #' . $commission['id'],
            'commission' => $commission,
            'mechanics' => Employee::mechanicOptions(),
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(string $id): void
    {
        $this->requirePost();
        $commission = Commission::find((int)$id);
        if (!$commission) {
            flash('danger', 'Comissão não encontrada.');
            $this->redirect('admin/comissoes');
        }
        $mechanicId = (int)$this->post('mechanic_id');
        if (!Employee::find($mechanicId)) {
            flash('danger', 'Selecione um mecânico válido.');
            $this->redirect('admin/comissoes/' . $id . '/editar');
        }
        $status = (string)$this->post('status', 'pendente');
        if (!isset(self::STATUSES[$status])) $status = 'pendente';
        $base = max(0, parse_money($this->post('base_amount', 0)));
        $pct = max(0, (float)str_replace(',', '.', (string)$this->post('pct', 0)));
        $amount = parse_money($this->post('amount', 0));
        if ($amount <= 0) $amount = round($base * $pct / 100, 2);
        $data = [
            'mechanic_id' => $mechanicId,
            'base_amount' => $base,
            'pct' => $pct,
            'amount' => $amount,
            'status' => $status,
            'paid_at' => $status === 'paga' ? ($commission['paid_at'] ?: now_db()) : null,
        ];
        Commission::updateRow((int)$id, $data);
        Audit::log('editar', 'commissions', (int)$id, 'Comissão editada: ' . money($amount) . ' (' . $status . ')');
        flash('success', 'Comissão atualizada.');
        $this->redirect('admin/comissoes/' . $id);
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
