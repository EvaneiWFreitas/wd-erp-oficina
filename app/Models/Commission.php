<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Commission extends Model
{
    protected static string $table = 'commissions';
    protected static array $fillable = ['mechanic_id', 'work_order_id', 'base_amount', 'pct', 'amount', 'status', 'paid_at'];

    public static function searchPaginated(int $page, int $perPage, string $status = '', int $mechanicId = 0): array
    {
        $where = [];
        $params = [];
        if ($status !== '') {
            $where[] = 'cm.status = ?';
            $params[] = $status;
        }
        if ($mechanicId > 0) {
            $where[] = 'cm.mechanic_id = ?';
            $params[] = $mechanicId;
        }
        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $total = (int)Database::value('SELECT COUNT(*) FROM commissions cm LEFT JOIN employees e ON e.id = cm.mechanic_id' . $whereSql, $params);
        $offset = (max(1, $page) - 1) * $perPage;
        $rows = Database::all(
            'SELECT cm.*, e.name AS mechanic_name, wo.number AS os_number FROM commissions cm
             LEFT JOIN employees e ON e.id = cm.mechanic_id
             LEFT JOIN work_orders wo ON wo.id = cm.work_order_id' . $whereSql .
            ' ORDER BY cm.id DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset,
            $params
        );
        return ['rows' => $rows, 'total' => $total, 'page' => max(1, $page), 'per_page' => $perPage];
    }
}
