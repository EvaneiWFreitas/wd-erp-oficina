<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Labels;
use App\Models\Budget;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Part;
use App\Models\Service;
use App\Models\Vehicle;
use App\Services\WorkOrderService;

class BudgetController extends AdminController
{
    protected string $module = 'budgets';

    public function index(): void
    {
        $q = trim((string)$this->query('q', ''));
        $status = (string)$this->query('status', '');
        $result = Budget::searchPaginated($this->page(), $this->perPage(), $q, $status);
        $this->view('budgets/index', [
            'pageTitle' => 'Orçamentos',
            'result' => $result,
            'q' => $q,
            'status' => $status,
            'statuses' => Labels::BUDGET_STATUS,
        ]);
    }

    public function create(): void
    {
        $this->form(null);
    }

    public function edit(string $id): void
    {
        $budget = $this->load($id);
        if ($budget['status'] === 'convertido') {
            flash('danger', 'Orçamento já convertido em OS.');
            $this->redirect('admin/orcamentos/' . $id);
        }
        $this->form($budget);
    }

    private function form(?array $budget): void
    {
        $this->view('budgets/form', [
            'pageTitle' => $budget ? 'Editar orçamento ' . $budget['number'] : 'Novo orçamento',
            'budget' => $budget,
            'clients' => Client::options(),
            'vehicles' => Database::all('SELECT id, client_id, brand, model, plate FROM vehicles ORDER BY brand, model'),
            'preClient' => $budget ? (int)$budget['client_id'] : (int)$this->query('client_id', 0),
            'preVehicle' => $budget ? (int)$budget['vehicle_id'] : (int)$this->query('vehicle_id', 0),
        ]);
    }

    public function store(): void
    {
        $this->requirePost();
        $clientId = (int)$this->post('client_id');
        $vehicleId = (int)$this->post('vehicle_id');
        $vehicle = Vehicle::find($vehicleId);
        if (!$clientId || !$vehicle || (int)$vehicle['client_id'] !== $clientId) {
            keep_old($_POST);
            flash('danger', 'Selecione um cliente e um veículo pertencente a ele.');
            $this->redirect('admin/orcamentos/novo');
        }
        $id = Budget::create([
            'number' => Budget::nextNumber(),
            'client_id' => $clientId,
            'vehicle_id' => $vehicleId,
            'status' => 'aberto',
            'valid_until' => $this->post('valid_until') ?: date('Y-m-d', strtotime('+7 days')),
            'notes' => trim((string)$this->post('notes', '')),
            'created_by' => Auth::id(),
        ]);
        Audit::log('criar', 'budgets', $id, 'Orçamento criado');
        flash('success', 'Orçamento criado. Adicione serviços e peças.');
        $this->redirect('admin/orcamentos/' . $id);
    }

    public function update(string $id): void
    {
        $this->requirePost();
        $budget = $this->load($id);
        $clientId = (int)$this->post('client_id');
        $vehicleId = (int)$this->post('vehicle_id');
        $vehicle = Vehicle::find($vehicleId);
        if (!$clientId || !$vehicle || (int)$vehicle['client_id'] !== $clientId) {
            flash('danger', 'Selecione um cliente e um veículo pertencente a ele.');
            $this->redirect('admin/orcamentos/' . $id . '/editar');
        }
        Budget::updateRow((int)$id, [
            'client_id' => $clientId,
            'vehicle_id' => $vehicleId,
            'valid_until' => $this->post('valid_until') ?: null,
            'notes' => trim((string)$this->post('notes', '')),
        ]);
        Audit::log('editar', 'budgets', (int)$id, 'Orçamento atualizado');
        flash('success', 'Orçamento atualizado.');
        $this->redirect('admin/orcamentos/' . $id);
    }

    public function show(string $id): void
    {
        $budget = $this->load($id);
        $this->view('budgets/show', [
            'pageTitle' => 'Orçamento ' . $budget['number'],
            'budget' => $budget,
            'items' => Budget::items((int)$id),
            'parts' => Part::all('name ASC'),
            'services' => Service::all('name ASC'),
            'mechanics' => Employee::mechanicOptions(),
            'statuses' => Labels::BUDGET_STATUS,
        ]);
    }

    public function addItem(string $id): void
    {
        $this->requirePost();
        $budget = $this->load($id);
        if (in_array($budget['status'], ['convertido', 'rejeitado'], true)) {
            flash('danger', 'Este orçamento não permite alteração de itens.');
            $this->redirect('admin/orcamentos/' . $id);
        }
        $type = (string)$this->post('type', 'avulso');
        if (!in_array($type, ['servico', 'peca', 'avulso'], true)) $type = 'avulso';
        $qty = max(0.01, parse_money($this->post('qty', 1)));
        $refId = $this->post('ref_id') ? (int)$this->post('ref_id') : null;
        $description = trim((string)$this->post('description', ''));
        $unit = parse_money($this->post('unit_price', 0));
        if ($type === 'servico') {
            $ref = $refId ? Service::find($refId) : null;
            if (!$ref) { flash('danger', 'Selecione um serviço válido.'); $this->redirect('admin/orcamentos/' . $id); }
            $description = $description ?: $ref['name'];
            $unit = $unit > 0 ? $unit : (float)$ref['price'];
        } elseif ($type === 'peca') {
            $ref = $refId ? Part::find($refId) : null;
            if (!$ref) { flash('danger', 'Selecione uma peça válida.'); $this->redirect('admin/orcamentos/' . $id); }
            $description = $description ?: $ref['name'];
            $unit = $unit > 0 ? $unit : (float)$ref['price'];
        } elseif ($description === '') {
            flash('danger', 'Descreva o item avulso.');
            $this->redirect('admin/orcamentos/' . $id);
        }
        Database::insert('budget_items', [
            'budget_id' => (int)$id,
            'type' => $type,
            'ref_id' => $refId,
            'description' => mb_substr($description, 0, 200),
            'qty' => $qty,
            'unit_price' => $unit,
            'total' => round($qty * $unit, 2),
        ]);
        $this->recalculate((int)$id);
        Audit::log('item', 'budgets', (int)$id, 'Item adicionado: ' . $description);
        flash('success', 'Item adicionado ao orçamento.');
        $this->redirect('admin/orcamentos/' . $id);
    }

    public function deleteItem(string $id, string $itemId): void
    {
        $this->requirePost();
        $budget = $this->load($id);
        if ($budget['status'] === 'convertido') {
            flash('danger', 'Orçamento convertido em OS não pode ser alterado.');
            $this->redirect('admin/orcamentos/' . $id);
        }
        Database::run('DELETE FROM budget_items WHERE id = ? AND budget_id = ?', [(int)$itemId, (int)$id]);
        $this->recalculate((int)$id);
        flash('success', 'Item removido.');
        $this->redirect('admin/orcamentos/' . $id);
    }

    public function adjustments(string $id): void
    {
        $this->requirePost();
        $this->load($id);
        Database::update('budgets', [
            'discount' => max(0, parse_money($this->post('discount', 0))),
            'surcharge' => max(0, parse_money($this->post('surcharge', 0))),
        ], 'id = ?', [(int)$id]);
        $this->recalculate((int)$id);
        flash('success', 'Valores do orçamento atualizados.');
        $this->redirect('admin/orcamentos/' . $id);
    }

    public function updateStatus(string $id): void
    {
        $this->requirePost();
        $budget = $this->load($id);
        $new = (string)$this->post('status', '');
        if (!isset(Labels::BUDGET_STATUS[$new]) || $new === 'convertido') {
            flash('danger', 'Status inválido.');
            $this->redirect('admin/orcamentos/' . $id);
        }
        if ($budget['status'] === 'convertido') {
            flash('danger', 'Orçamento convertido não pode ter o status alterado.');
            $this->redirect('admin/orcamentos/' . $id);
        }
        Database::update('budgets', [
            'status' => $new,
            'approved_at' => $new === 'aprovado' ? now_db() : $budget['approved_at'],
        ], 'id = ?', [(int)$id]);
        Audit::log('status', 'budgets', (int)$id, 'Status alterado para ' . $new);
        flash('success', 'Status atualizado para "' . Labels::status($new) . '".');
        $this->redirect('admin/orcamentos/' . $id);
    }

    public function convert(string $id): void
    {
        $this->requirePost();
        $this->load($id);
        try {
            $osId = WorkOrderService::convertBudget((int)$id, $this->post('mechanic_id') ? (int)$this->post('mechanic_id') : null);
            Audit::log('converter', 'budgets', (int)$id, 'Orçamento convertido na OS #' . $osId);
            flash('success', 'Orçamento convertido em OS com sucesso.');
            $this->redirect('admin/os/' . $osId);
        } catch (\Throwable $e) {
            flash('danger', $e->getMessage());
            $this->redirect('admin/orcamentos/' . $id);
        }
    }

    public function printView(string $id): void
    {
        $budget = $this->load($id);
        $this->view('budgets/print', [
            'pageTitle' => 'Orçamento ' . $budget['number'],
            'budget' => $budget,
            'items' => Budget::items((int)$id),
        ], null);
    }

    public function destroy(string $id): void
    {
        $this->requirePost();
        $budget = $this->load($id);
        if ($budget['status'] === 'convertido') {
            flash('danger', 'Orçamento convertido em OS não pode ser excluído.');
            $this->redirect('admin/orcamentos/' . $id);
        }
        Budget::deleteRow((int)$id);
        Audit::log('excluir', 'budgets', (int)$id, 'Orçamento excluído');
        flash('success', 'Orçamento excluído.');
        $this->redirect('admin/orcamentos');
    }

    private function recalculate(int $budgetId): void
    {
        $subtotal = (float)Database::value('SELECT COALESCE(SUM(total),0) FROM budget_items WHERE budget_id = ?', [$budgetId]);
        $budget = Budget::find($budgetId);
        $total = max(0, round($subtotal - (float)$budget['discount'] + (float)$budget['surcharge'], 2));
        Database::update('budgets', ['subtotal' => $subtotal, 'total' => $total], 'id = ?', [$budgetId]);
    }

    private function load(string $id): array
    {
        $budget = Budget::detail((int)$id);
        if (!$budget) {
            flash('danger', 'Orçamento não encontrado.');
            $this->redirect('admin/orcamentos');
        }
        return $budget;
    }
}
