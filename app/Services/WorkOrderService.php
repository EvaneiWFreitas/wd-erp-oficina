<?php
namespace App\Services;

use App\Core\Auth;
use App\Core\Database;
use App\Models\Account;
use App\Models\Budget;
use App\Models\Commission;
use App\Models\Part;
use App\Models\WorkOrder;

class WorkOrderService
{
    /**
     * Efeitos colaterais ao concluir uma OS: baixa de estoque, conta a receber e comissões.
     */
    public static function onCompleted(int $osId): void
    {
        $os = WorkOrder::find($osId);
        if (!$os || $os['status'] === 'cancelada') return;

        Database::transaction(function () use ($os) {
            $items = WorkOrder::items((int)$os['id']);

            if (!(int)$os['stock_applied']) {
                foreach ($items as $item) {
                    if ($item['type'] !== 'peca' || !$item['ref_id']) continue;
                    $part = Part::find((int)$item['ref_id']);
                    if (!$part) continue;
                    $qty = (float)$item['qty'];
                    $available = (float)$part['stock_qty'];
                    if ($available < $qty) {
                        throw new \RuntimeException('Estoque insuficiente da peça "' . $part['name'] . '" (disponível ' . $available . ', necessário ' . $qty . '). Ajuste o estoque e conclua novamente.');
                    }
                    Part::adjustStock(
                        (int)$part['id'],
                        $qty,
                        'saida',
                        (float)$part['cost'],
                        'Utilização na OS ' . $os['number'],
                        'work_order',
                        (int)$os['id'],
                        Auth::id()
                    );
                }
                Database::update('work_orders', ['stock_applied' => 1], 'id = ?', [$os['id']]);
            }

            if (!(int)$os['finance_applied'] && (float)$os['total'] > 0) {
                $catId = Database::value("SELECT id FROM financial_categories WHERE name = 'Serviços prestados' LIMIT 1");
                $days = (int)setting('financial_default_due_days', 30);
                $osNumber = $os['number'];
                $clientId = (int)$os['client_id'];
                $total = (float)$os['total'];
                $exists = Database::value("SELECT COUNT(*) FROM accounts WHERE work_order_id = ? AND type = 'receber'", [(int)$os['id']]);
                if (!$exists) {
                    Database::insert('accounts', [
                        'type' => 'receber',
                        'description' => 'OS ' . $osNumber . ' — ' . ($os['complaint'] ? mb_substr($os['complaint'], 0, 80) : 'Serviços prestados'),
                        'category_id' => $catId ?: null,
                        'client_id' => $clientId,
                        'work_order_id' => (int)$os['id'],
                        'amount' => $total,
                        'paid_amount' => 0,
                        'due_date' => date('Y-m-d', strtotime('+' . $days . ' days')),
                        'status' => 'aberto',
                        'created_by' => Auth::id(),
                    ]);
                }
                Database::update('work_orders', ['finance_applied' => 1], 'id = ?', [$os['id']]);
            }

            if ($os['mechanic_id']) {
                $mechanic = Database::first('SELECT * FROM employees WHERE id = ?', [(int)$os['mechanic_id']]);
                $exists = Database::value('SELECT COUNT(*) FROM commissions WHERE work_order_id = ?', [(int)$os['id']]);
                if ($mechanic && !$exists) {
                    $labor = 0.0;
                    foreach ($items as $item) if ($item['type'] === 'servico') $labor += (float)$item['total'];
                    $pct = (float)$mechanic['commission_pct'];
                    if ($pct > 0 && $labor > 0) {
                        Database::insert('commissions', [
                            'mechanic_id' => (int)$mechanic['id'],
                            'work_order_id' => (int)$os['id'],
                            'base_amount' => $labor,
                            'pct' => $pct,
                            'amount' => round($labor * $pct / 100, 2),
                            'status' => 'pendente',
                        ]);
                    }
                }
            }

            Database::update('work_orders', ['finished_at' => $os['finished_at'] ?: now_db()], 'id = ?', [$os['id']]);
        });
    }

    public static function onCancelled(int $osId): void
    {
        $os = WorkOrder::find($osId);
        if (!$os) return;
        Database::transaction(function () use ($os) {
            if ((int)$os['stock_applied']) {
                foreach (WorkOrder::items((int)$os['id']) as $item) {
                    if ($item['type'] !== 'peca' || !$item['ref_id']) continue;
                    $part = Part::find((int)$item['ref_id']);
                    if (!$part) continue;
                    Part::adjustStock(
                        (int)$part['id'],
                        (float)$item['qty'],
                        'entrada',
                        (float)$part['cost'],
                        'Estorno por cancelamento da OS ' . $os['number'],
                        'work_order',
                        (int)$os['id'],
                        Auth::id()
                    );
                }
            }
            Database::run("UPDATE accounts SET status = 'cancelado' WHERE work_order_id = ? AND status IN ('aberto','parcial')", [(int)$os['id']]);
            Database::run("DELETE FROM commissions WHERE work_order_id = ? AND status = 'pendente'", [(int)$os['id']]);
            Database::update('work_orders', [
                'stock_applied' => 0,
                'finance_applied' => 0,
                'delivered_at' => null,
            ], 'id = ?', [$os['id']]);
        });
    }

    /**
     * Exclui a OS desfazendo seus efeitos: estorna o estoque, remove as comissões
     * geradas por ela e as contas ainda não pagas. Contas já pagas são preservadas
     * (as FKs ON DELETE SET NULL desfazem apenas o vínculo com a OS).
     */
    public static function purge(int $osId): void
    {
        $os = WorkOrder::find($osId);
        if (!$os) return;
        Database::transaction(function () use ($os) {
            if ((int)$os['stock_applied']) {
                foreach (WorkOrder::items((int)$os['id']) as $item) {
                    if ($item['type'] !== 'peca' || !$item['ref_id']) continue;
                    $part = Part::find((int)$item['ref_id']);
                    if (!$part) continue;
                    Part::adjustStock(
                        (int)$part['id'],
                        (float)$item['qty'],
                        'entrada',
                        (float)$part['cost'],
                        'Estorno por exclusão da OS ' . $os['number'],
                        'work_order',
                        (int)$os['id'],
                        Auth::id()
                    );
                }
            }
            Database::run('DELETE FROM commissions WHERE work_order_id = ?', [(int)$os['id']]);
            Database::run("DELETE FROM accounts WHERE work_order_id = ? AND paid_amount <= 0 AND status NOT IN ('pago','parcial')", [(int)$os['id']]);
            Database::run('DELETE FROM work_orders WHERE id = ?', [(int)$os['id']]);
        });
    }

    public static function recalculate(int $osId): float
    {
        $items = WorkOrder::items($osId);
        $subtotal = 0.0;
        foreach ($items as $item) $subtotal += (float)$item['total'];
        $os = WorkOrder::find($osId);
        $discount = (float)$os['discount'];
        $surcharge = (float)$os['surcharge'];
        $total = max(0, round($subtotal - $discount + $surcharge, 2));
        Database::update('work_orders', ['subtotal' => $subtotal, 'total' => $total], 'id = ?', [$osId]);
        return $total;
    }

    public static function convertBudget(int $budgetId, ?int $mechanicId = null): int
    {
        $budget = Budget::detail($budgetId);
        if (!$budget) throw new \RuntimeException('Orçamento não encontrado.');
        if (in_array($budget['status'], ['convertido'], true)) throw new \RuntimeException('Este orçamento já foi convertido em OS.');
        if ($budget['status'] !== 'aprovado') throw new \RuntimeException('Aprove o orçamento antes de convertê-lo em OS.');

        return Database::transaction(function () use ($budget, $mechanicId) {
            $number = WorkOrder::nextNumber();
            $id = Database::insert('work_orders', [
                'number' => $number,
                'client_id' => (int)$budget['client_id'],
                'vehicle_id' => (int)$budget['vehicle_id'],
                'mechanic_id' => $mechanicId ?: null,
                'budget_id' => (int)$budget['id'],
                'status' => 'aguardando_execucao',
                'entry_at' => now_db(),
                'complaint' => $budget['notes'],
                'subtotal' => (float)$budget['subtotal'],
                'discount' => (float)$budget['discount'],
                'surcharge' => (float)$budget['surcharge'],
                'total' => (float)$budget['total'],
                'created_by' => Auth::id(),
            ]);
            foreach (Budget::items((int)$budget['id']) as $item) {
                Database::insert('work_order_items', [
                    'work_order_id' => $id,
                    'type' => $item['type'],
                    'ref_id' => $item['ref_id'],
                    'description' => $item['description'],
                    'qty' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'total' => $item['total'],
                ]);
            }
            Database::update('budgets', ['status' => 'convertido'], 'id = ?', [(int)$budget['id']]);
            return $id;
        });
    }
}
