<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Budget extends Model
{
    protected static string $table = 'budgets';
    protected static array $fillable = [
        'number', 'client_id', 'vehicle_id', 'status', 'subtotal', 'discount', 'surcharge',
        'total', 'valid_until', 'notes', 'approved_at', 'created_by',
    ];
    protected static array $searchable = ['number'];

    public static function nextNumber(): string
    {
        $year = date('Y');
        $max = (int)Database::value('SELECT MAX(CAST(SUBSTRING(number, 8) AS UNSIGNED)) FROM budgets WHERE number LIKE ?', ['ORC' . $year . '-%']);
        return 'ORC' . $year . '-' . str_pad((string)($max + 1), 4, '0', STR_PAD_LEFT);
    }

    public static function searchPaginated(int $page, int $perPage, string $q = '', string $status = ''): array
    {
        $where = [];
        $params = [];
        if ($q !== '') {
            $where[] = '(b.number LIKE ? OR c.name LIKE ? OR v.plate LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%");
        }
        if ($status !== '') {
            $where[] = 'b.status = ?';
            $params[] = $status;
        }
        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $total = (int)Database::value('SELECT COUNT(*) FROM budgets b JOIN clients c ON c.id = b.client_id JOIN vehicles v ON v.id = b.vehicle_id' . $whereSql, $params);
        $offset = (max(1, $page) - 1) * $perPage;
        $rows = Database::all(
            'SELECT b.*, c.name AS client_name, v.brand, v.model, v.plate FROM budgets b
             JOIN clients c ON c.id = b.client_id JOIN vehicles v ON v.id = b.vehicle_id' .
            $whereSql . ' ORDER BY b.id DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset,
            $params
        );
        return ['rows' => $rows, 'total' => $total, 'page' => max(1, $page), 'per_page' => $perPage];
    }

    public static function detail(int $id): ?array
    {
        return Database::first(
            'SELECT b.*, c.name AS client_name, c.code AS client_code, c.phone AS client_phone, c.whatsapp AS client_whatsapp,
                    v.brand, v.model, v.plate, v.category, v.year_model
             FROM budgets b JOIN clients c ON c.id = b.client_id JOIN vehicles v ON v.id = b.vehicle_id WHERE b.id = ?',
            [$id]
        );
    }

    public static function items(int $id): array
    {
        return Database::all('SELECT * FROM budget_items WHERE budget_id = ? ORDER BY id', [$id]);
    }
}
