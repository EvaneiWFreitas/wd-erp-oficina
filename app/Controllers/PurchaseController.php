<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Database;
use App\Models\Part;
use App\Models\Purchase;
use App\Models\Supplier;

class PurchaseController extends AdminController
{
    protected string $module = 'purchases';

    public const STATUSES = ['solicitado' => 'Solicitado', 'recebido' => 'Recebido', 'cancelado' => 'Cancelado'];

    public function index(): void
    {
        $q = trim((string)$this->query('q', ''));
        $status = (string)$this->query('status', '');
        $result = Purchase::searchPaginated($this->page(), $this->perPage(), $q, $status);
        $this->view('purchases/index', [
            'pageTitle' => 'Compras',
            'result' => $result,
            'q' => $q,
            'status' => $status,
            'statuses' => self::STATUSES,
            'totals' => [
                'abertas' => (float)Database::value("SELECT COALESCE(SUM(total),0) FROM purchases WHERE status = 'solicitado'"),
                'recebidas_mes' => (float)Database::value("SELECT COALESCE(SUM(total),0) FROM purchases WHERE status = 'recebido' AND received_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')"),
            ],
        ]);
    }

    public function create(): void
    {
        $this->view('purchases/form', [
            'pageTitle' => 'Nova compra',
            'suppliers' => Supplier::options(),
            'purchase' => null,
        ]);
    }

    public function edit(string $id): void
    {
        $purchase = $this->load($id);
        if ($purchase['status'] !== 'solicitado') {
            flash('danger', 'Somente compras solicitadas podem ser editadas.');
            $this->redirect('admin/compras/' . $id);
        }
        $this->view('purchases/form', [
            'pageTitle' => 'Editar compra ' . $purchase['number'],
            'suppliers' => Supplier::options(),
            'purchase' => $purchase,
        ]);
    }

    public function update(string $id): void
    {
        $this->requirePost();
        $purchase = $this->load($id);
        if ($purchase['status'] !== 'solicitado') {
            flash('danger', 'Somente compras solicitadas podem ser editadas.');
            $this->redirect('admin/compras/' . $id);
        }
        Purchase::updateRow((int)$id, [
            'supplier_id' => $this->post('supplier_id') ? (int)$this->post('supplier_id') : null,
            'notes' => trim((string)$this->post('notes', '')),
        ]);
        Audit::log('editar', 'purchases', (int)$id, 'Compra editada: ' . $purchase['number']);
        flash('success', 'Compra atualizada.');
        $this->redirect('admin/compras/' . $id);
    }

    public function store(): void
    {
        $this->requirePost();
        $id = Purchase::create([
            'supplier_id' => $this->post('supplier_id') ? (int)$this->post('supplier_id') : null,
            'number' => Purchase::nextNumber(),
            'status' => 'solicitado',
            'total' => 0,
            'notes' => trim((string)$this->post('notes', '')),
            'created_by' => Auth::id(),
        ]);
        Audit::log('criar', 'purchases', $id, 'Compra criada');
        flash('success', 'Compra criada. Adicione as peças e receba a mercadoria.');
        $this->redirect('admin/compras/' . $id);
    }

    public function show(string $id): void
    {
        $purchase = $this->load($id);
        $this->view('purchases/show', [
            'pageTitle' => 'Compra ' . $purchase['number'],
            'purchase' => $purchase,
            'items' => Purchase::items((int)$id),
            'parts' => Part::all('name ASC'),
            'statuses' => self::STATUSES,
            'defaultDue' => date('Y-m-d', strtotime('+' . (int)setting('financial_default_due_days', 30) . ' days')),
        ]);
    }

    public function addItem(string $id): void
    {
        $this->requirePost();
        $purchase = $this->load($id);
        if ($purchase['status'] !== 'solicitado') {
            flash('danger', 'Somente compras solicitadas podem ser alteradas.');
            $this->redirect('admin/compras/' . $id);
        }
        $partId = $this->post('part_id') ? (int)$this->post('part_id') : null;
        $part = $partId ? Part::find($partId) : null;
        $description = trim((string)$this->post('description', ''));
        $qty = max(0.01, parse_money($this->post('qty', 1)));
        $unitCost = parse_money($this->post('unit_cost', 0));
        if ($part) {
            $description = $description ?: $part['name'];
            $unitCost = $unitCost > 0 ? $unitCost : (float)$part['cost'];
        }
        if ($description === '') {
            flash('danger', 'Selecione uma peça ou descreva o item.');
            $this->redirect('admin/compras/' . $id);
        }
        Database::insert('purchase_items', [
            'purchase_id' => (int)$id,
            'part_id' => $partId,
            'description' => mb_substr($description, 0, 200),
            'qty' => $qty,
            'unit_cost' => $unitCost,
            'total' => round($qty * $unitCost, 2),
        ]);
        $this->recalculate((int)$id);
        Audit::log('item', 'purchases', (int)$id, 'Item adicionado: ' . $description);
        flash('success', 'Item adicionado à compra.');
        $this->redirect('admin/compras/' . $id);
    }

    public function deleteItem(string $id, string $itemId): void
    {
        $this->requirePost();
        $purchase = $this->load($id);
        if ($purchase['status'] !== 'solicitado') {
            flash('danger', 'Somente compras solicitadas podem ser alteradas.');
            $this->redirect('admin/compras/' . $id);
        }
        Database::run('DELETE FROM purchase_items WHERE id = ? AND purchase_id = ?', [(int)$itemId, (int)$id]);
        $this->recalculate((int)$id);
        flash('success', 'Item removido da compra.');
        $this->redirect('admin/compras/' . $id);
    }

    public function receive(string $id): void
    {
        $this->requirePost();
        $purchase = $this->load($id);
        if ($purchase['status'] !== 'solicitado') {
            flash('danger', 'Somente compras solicitadas podem ser recebidas.');
            $this->redirect('admin/compras/' . $id);
        }
        $items = Purchase::items((int)$id);
        if (!$items) {
            flash('danger', 'Adicione itens antes de receber a compra.');
            $this->redirect('admin/compras/' . $id);
        }
        try {
            Database::transaction(function () use ($purchase, $items, $id) {
                foreach ($items as $item) {
                    if ($item['part_id']) {
                        Part::adjustStock(
                            (int)$item['part_id'],
                            (float)$item['qty'],
                            'entrada',
                            (float)$item['unit_cost'],
                            'Compra ' . $purchase['number'],
                            'purchase',
                            (int)$id,
                            Auth::id()
                        );
                    }
                }
                Database::update('purchases', [
                    'status' => 'recebido',
                    'received_at' => now_db(),
                ], 'id = ?', [(int)$id]);
                $categoryId = (int)Database::value("SELECT id FROM financial_categories WHERE name = 'Fornecedores e peças' LIMIT 1");
                Database::insert('accounts', [
                    'type' => 'pagar',
                    'description' => 'Compra ' . $purchase['number'] . ($purchase['supplier_name'] ? ' — ' . $purchase['supplier_name'] : ''),
                    'category_id' => $categoryId ?: null,
                    'cost_center_id' => null,
                    'supplier_id' => $purchase['supplier_id'] ? (int)$purchase['supplier_id'] : null,
                    'amount' => (float)$purchase['total'],
                    'paid_amount' => 0,
                    'due_date' => $this->post('due_date') ?: date('Y-m-d', strtotime('+' . (int)setting('financial_default_due_days', 30) . ' days')),
                    'status' => 'aberto',
                    'notes' => 'Gerada automaticamente pelo recebimento da compra ' . $purchase['number'],
                    'created_by' => Auth::id(),
                ]);
            });
            Audit::log('receber', 'purchases', (int)$id, 'Compra recebida: ' . $purchase['number']);
            flash('success', 'Compra recebida: estoque atualizado e conta a pagar gerada.');
        } catch (\Throwable $e) {
            flash('danger', 'Falha ao receber compra: ' . $e->getMessage());
        }
        $this->redirect('admin/compras/' . $id);
    }

    public function cancel(string $id): void
    {
        $this->requirePost();
        $purchase = $this->load($id);
        if ($purchase['status'] !== 'solicitado') {
            flash('danger', 'Somente compras solicitadas podem ser canceladas.');
            $this->redirect('admin/compras/' . $id);
        }
        Purchase::updateRow((int)$id, ['status' => 'cancelado']);
        Audit::log('cancelar', 'purchases', (int)$id, 'Compra cancelada: ' . $purchase['number']);
        flash('success', 'Compra cancelada.');
        $this->redirect('admin/compras');
    }

    public function destroy(string $id): void
    {
        $this->requirePost();
        $purchase = $this->load($id);
        if ($purchase['status'] === 'recebido') {
            $items = Purchase::items((int)$id);
            try {
                Database::transaction(function () use ($purchase, $items, $id) {
                    foreach ($items as $item) {
                        if ($item['part_id']) {
                            Part::adjustStock(
                                (int)$item['part_id'],
                                (float)$item['qty'],
                                'saida',
                                (float)$item['unit_cost'],
                                'Estorno por exclusão da compra ' . $purchase['number'],
                                'purchase',
                                (int)$id,
                                Auth::id()
                            );
                        }
                    }
                    Database::run(
                        "DELETE FROM accounts WHERE type = 'pagar' AND paid_amount <= 0 AND status NOT IN ('pago','parcial') AND (description LIKE ? OR notes LIKE ?)",
                        ['Compra ' . $purchase['number'] . '%', '%' . $purchase['number'] . '%']
                    );
                    Database::run('DELETE FROM purchases WHERE id = ?', [(int)$id]);
                });
            } catch (\Throwable $e) {
                flash('danger', 'Não foi possível excluir a compra: ' . $e->getMessage());
                $this->redirect('admin/compras/' . $id);
            }
            Audit::log('excluir', 'purchases', (int)$id, 'Compra recebida excluída com estorno: ' . $purchase['number']);
            flash('success', 'Compra excluída. Estoque estornado e conta a pagar não paga removida.');
        } else {
            Purchase::deleteRow((int)$id);
            Audit::log('excluir', 'purchases', (int)$id, 'Compra excluída: ' . $purchase['number']);
            flash('success', 'Compra excluída.');
        }
        $this->redirect('admin/compras');
    }

    private function recalculate(int $purchaseId): void
    {
        $total = (float)Database::value('SELECT COALESCE(SUM(total),0) FROM purchase_items WHERE purchase_id = ?', [$purchaseId]);
        Database::update('purchases', ['total' => $total], 'id = ?', [$purchaseId]);
    }

    private function load(string $id): array
    {
        $purchase = Purchase::detail((int)$id);
        if (!$purchase) {
            flash('danger', 'Compra não encontrada.');
            $this->redirect('admin/compras');
        }
        return $purchase;
    }
}
