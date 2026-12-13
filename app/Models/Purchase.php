<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Purchase extends Model
{
    protected static string $table = 'purchases';
    protected static array $fillable = ['supplier_id', 'number', 'status', 'total', 'notes', 'received_at', 'created_by'];

    public static function nextNumber(): string
    {
        $max = (int)Database::value("SELECT MAX(CAST(SUBSTRING(number,4) AS UNSIGNED)) FROM purchases WHERE number LIKE 'CMP%'");
        return 'CMP' . str_pad((string)($max + 1), 5, '0', STR_PAD_LEFT);
    }

    public static function searchPaginated(int $page, int $perPage, string $q = '', string $status = ''): array
    {
        $where = [];
        $params = [];
        if ($q !== '') {
            $where[] = '(p.number LIKE ? OR s.name LIKE ?)';
            array_push($params, "%$q%", "%$q%");
        }
        if ($status !== '') {
            $where[] = 'p.status = ?';
            $params[] = $status;
        }
        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $total = (int)Database::value('SELECT COUNT(*) FROM purchases p LEFT JOIN suppliers s ON s.id = p.supplier_id' . $whereSql, $params);
        $offset = (max(1, $page) - 1) * $perPage;
        $rows = Database::all(
            'SELECT p.*, s.name AS supplier_name FROM purchases p LEFT JOIN suppliers s ON s.id = p.supplier_id' . $whereSql .
            ' ORDER BY p.id DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset,
            $params
        );
        return ['rows' => $rows, 'total' => $total, 'page' => max(1, $page), 'per_page' => $perPage];
    }

    public static function detail(int $id): ?array
    {
        return Database::first('SELECT p.*, s.name AS supplier_name FROM purchases p LEFT JOIN suppliers s ON s.id = p.supplier_id WHERE p.id = ?', [$id]);
    }

    public static function items(int $id): array
    {
        return Database::all('SELECT pi.*, pa.name AS part_name, pa.code AS part_code FROM purchase_items pi LEFT JOIN parts pa ON pa.id = pi.part_id WHERE pi.purchase_id = ? ORDER BY pi.id', [$id]);
    }
}
