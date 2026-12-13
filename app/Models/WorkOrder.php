<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class WorkOrder extends Model
{
    protected static string $table = 'work_orders';
    protected static array $fillable = [
        'number', 'client_id', 'vehicle_id', 'mechanic_id', 'budget_id', 'status', 'entry_at',
        'mileage_in', 'fuel_level', 'complaint', 'diagnosis', 'subtotal', 'discount', 'surcharge',
        'total', 'expected_delivery', 'notes', 'checklist_entry', 'checklist_exit',
        'signature_customer', 'signature_tech', 'stock_applied', 'finance_applied',
        'created_by', 'finished_at', 'delivered_at',
    ];
    protected static array $searchable = ['number', 'complaint', 'status'];

    public static function nextNumber(): string
    {
        $year = date('Y');
        $max = (int)Database::value('SELECT MAX(CAST(SUBSTRING(number, 8) AS UNSIGNED)) FROM work_orders WHERE number LIKE ?', ['OS' . $year . '-%']);
        return 'OS' . $year . '-' . str_pad((string)($max + 1), 4, '0', STR_PAD_LEFT);
    }

    public static function searchPaginated(int $page, int $perPage, string $q = '', string $status = ''): array
    {
        $where = [];
        $params = [];
        if ($q !== '') {
            $where[] = '(wo.number LIKE ? OR c.name LIKE ? OR v.plate LIKE ? OR v.model LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%", "%$q%");
        }
        if ($status !== '') {
            $where[] = 'wo.status = ?';
            $params[] = $status;
        }
        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $total = (int)Database::value(
            'SELECT COUNT(*) FROM work_orders wo JOIN clients c ON c.id = wo.client_id JOIN vehicles v ON v.id = wo.vehicle_id' . $whereSql,
            $params
        );
        $offset = (max(1, $page) - 1) * $perPage;
        $rows = Database::all(
            'SELECT wo.*, c.name AS client_name, v.brand, v.model, v.plate, v.category, e.name AS mechanic_name
             FROM work_orders wo
             JOIN clients c ON c.id = wo.client_id
             JOIN vehicles v ON v.id = wo.vehicle_id
             LEFT JOIN employees e ON e.id = wo.mechanic_id' . $whereSql .
            ' ORDER BY wo.id DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset,
            $params
        );
        return ['rows' => $rows, 'total' => $total, 'page' => max(1, $page), 'per_page' => $perPage];
    }

    public static function detail(int $id): ?array
    {
        return Database::first(
            'SELECT wo.*, c.name AS client_name, c.code AS client_code, c.phone AS client_phone, c.whatsapp AS client_whatsapp,
                    c.document AS client_document, c.address AS client_address, c.city AS client_city, c.state AS client_state,
                    v.brand, v.model, v.plate, v.category, v.year_model, v.color, v.mileage AS vehicle_mileage,
                    e.name AS mechanic_name, u.name AS creator_name
             FROM work_orders wo
             JOIN clients c ON c.id = wo.client_id
             JOIN vehicles v ON v.id = wo.vehicle_id
             LEFT JOIN employees e ON e.id = wo.mechanic_id
             LEFT JOIN users u ON u.id = wo.created_by
             WHERE wo.id = ?',
            [$id]
        );
    }

    public static function items(int $id): array
    {
        return Database::all('SELECT * FROM work_order_items WHERE work_order_id = ? ORDER BY id', [$id]);
    }

    public static function photos(int $id, ?string $phase = null): array
    {
        $sql = 'SELECT * FROM work_order_photos WHERE work_order_id = ?';
        $params = [$id];
        if ($phase) {
            $sql .= ' AND phase = ?';
            $params[] = $phase;
        }
        return Database::all($sql . ' ORDER BY id', $params);
    }
}
