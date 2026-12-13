<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class FinancialCategory extends Model
{
    protected static string $table = 'financial_categories';
    protected static array $fillable = ['name', 'type'];
    protected static string $orderBy = 'name ASC';
}

class CostCenter extends Model
{
    protected static string $table = 'cost_centers';
    protected static array $fillable = ['name'];
    protected static string $orderBy = 'name ASC';
}

class Account extends Model
{
    protected static string $table = 'accounts';
    protected static array $fillable = [
        'type', 'description', 'category_id', 'cost_center_id', 'client_id', 'supplier_id',
        'work_order_id', 'amount', 'paid_amount', 'due_date', 'status', 'payment_method', 'notes', 'created_by', 'paid_at',
    ];
    protected static array $searchable = ['description', 'payment_method'];

    public static function searchPaginated(string $type, int $page, int $perPage, string $q = '', string $status = '', string $from = '', string $to = ''): array
    {
        $where = ['a.type = ?'];
        $params = [$type];
        if ($q !== '') {
            $where[] = '(a.description LIKE ? OR c.name LIKE ? OR s.name LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%");
        }
        if ($status !== '') {
            if ($status === 'vencida') {
                $where[] = "a.status IN ('aberto','parcial') AND a.due_date < CURDATE()";
            } else {
                $where[] = 'a.status = ?';
                $params[] = $status;
            }
        }
        if ($from !== '') {
            $where[] = 'a.due_date >= ?';
            $params[] = $from;
        }
        if ($to !== '') {
            $where[] = 'a.due_date <= ?';
            $params[] = $to;
        }
        $whereSql = ' WHERE ' . implode(' AND ', $where);
        $base = 'FROM accounts a LEFT JOIN clients c ON c.id = a.client_id LEFT JOIN suppliers s ON s.id = a.supplier_id' . $whereSql;
        $total = (int)Database::value('SELECT COUNT(*) ' . $base, $params);
        $offset = (max(1, $page) - 1) * $perPage;
        $rows = Database::all(
            'SELECT a.*, fc.name AS category_name, cc.name AS cost_center_name, c.name AS client_name, s.name AS supplier_name, wo.number AS os_number ' .
            str_replace('FROM accounts a', 'FROM accounts a LEFT JOIN financial_categories fc ON fc.id = a.category_id LEFT JOIN cost_centers cc ON cc.id = a.cost_center_id LEFT JOIN work_orders wo ON wo.id = a.work_order_id', $base) .
            ' ORDER BY a.due_date ASC, a.id DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset,
            $params
        );
        return ['rows' => $rows, 'total' => $total, 'page' => max(1, $page), 'per_page' => $perPage];
    }

    public static function totals(string $type, ?string $from = null, ?string $to = null): array
    {
        $where = ['type = ?', "status <> 'cancelado'"];
        $params = [$type];
        if ($from) {
            $where[] = 'due_date >= ?';
            $params[] = $from;
        }
        if ($to) {
            $where[] = 'due_date <= ?';
            $params[] = $to;
        }
        $row = Database::first(
            'SELECT
                COALESCE(SUM(amount),0) AS total,
                COALESCE(SUM(paid_amount),0) AS paid,
                COALESCE(SUM(CASE WHEN status IN ("aberto","parcial") AND due_date < CURDATE() THEN amount - paid_amount ELSE 0 END),0) AS overdue
             FROM accounts WHERE ' . implode(' AND ', $where),
            $params
        );
        $row['open'] = (float)$row['total'] - (float)$row['paid'];
        return $row;
    }

    public static function registerPayment(int $id, float $amount, ?string $method, ?int $cashRegisterId = null): void
    {
        $acc = self::find($id);
        if (!$acc) throw new \RuntimeException('Conta não encontrada.');
        $amount = round($amount, 2);
        if ($amount <= 0) throw new \RuntimeException('Valor de pagamento inválido.');
        $remaining = (float)$acc['amount'] - (float)$acc['paid_amount'];
        if ($amount > $remaining + 0.001) $amount = $remaining;
        $paid = (float)$acc['paid_amount'] + $amount;
        $status = $paid >= (float)$acc['amount'] - 0.001 ? 'pago' : 'parcial';
        Database::transaction(function () use ($id, $paid, $status, $method, $acc, $amount, $cashRegisterId) {
            Database::update('accounts', [
                'paid_amount' => $paid,
                'status' => $status,
                'payment_method' => $method ?: $acc['payment_method'],
                'paid_at' => $status === 'pago' ? now_db() : $acc['paid_at'],
            ], 'id = ?', [$id]);
            Database::insert('audit_logs', [
                'user_id' => \App\Core\Auth::id(),
                'action' => 'baixa_financeira',
                'module' => 'financial',
                'record_id' => $id,
                'details' => ($acc['type'] === 'receber' ? 'Recebimento' : 'Pagamento') . ' de ' . money($amount) . ' (' . $status . ')',
                'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
            if ($cashRegisterId) {
                $reg = CashRegister::find($cashRegisterId);
                if ($reg && $reg['status'] === 'aberto') {
                    Database::insert('cash_movements', [
                        'cash_register_id' => $cashRegisterId,
                        'type' => $acc['type'] === 'receber' ? 'entrada' : 'saida',
                        'description' => ($acc['type'] === 'receber' ? 'Recebimento: ' : 'Pagamento: ') . $acc['description'],
                        'amount' => $amount,
                        'payment_method' => $method,
                        'ref_type' => 'account',
                        'ref_id' => $id,
                        'user_id' => \App\Core\Auth::id(),
                    ]);
                }
            }
        });
    }
}
