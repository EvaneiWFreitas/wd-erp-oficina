<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Vehicle extends Model
{
    protected static string $table = 'vehicles';
    protected static array $fillable = [
        'client_id', 'category', 'brand', 'model', 'year_manuf', 'year_model', 'plate', 'renavam',
        'chassis', 'color', 'fuel', 'mileage', 'engine_number', 'doors', 'transmission', 'engine_size', 'notes', 'active',
    ];
    protected static array $searchable = ['brand', 'model', 'plate', 'chassis', 'renavam'];

    public static function searchPaginated(int $page, int $perPage, string $q = '', string $category = '', ?int $clientId = null): array
    {
        $where = [];
        $params = [];
        if ($q !== '') {
            $where[] = '(v.brand LIKE ? OR v.model LIKE ? OR v.plate LIKE ? OR c.name LIKE ? OR v.chassis LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%", "%$q%", "%$q%");
        }
        if ($category !== '') {
            $where[] = 'v.category = ?';
            $params[] = $category;
        }
        if ($clientId) {
            $where[] = 'v.client_id = ?';
            $params[] = $clientId;
        }
        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $total = (int)Database::value('SELECT COUNT(*) FROM vehicles v JOIN clients c ON c.id = v.client_id' . $whereSql, $params);
        $offset = (max(1, $page) - 1) * $perPage;
        $rows = Database::all(
            'SELECT v.*, c.name AS client_name, c.code AS client_code FROM vehicles v
             JOIN clients c ON c.id = v.client_id' . $whereSql . ' ORDER BY v.id DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset,
            $params
        );
        return ['rows' => $rows, 'total' => $total, 'page' => max(1, $page), 'per_page' => $perPage];
    }

    public static function options(...$args): array
    {
        $clientId = $args[0] ?? null;
        $sql = 'SELECT id, brand, model, plate FROM vehicles';
        $params = [];
        if ($clientId) {
            $sql .= ' WHERE client_id = ?';
            $params[] = $clientId;
        }
        $sql .= ' ORDER BY brand, model';
        $rows = Database::all($sql, $params);
        $out = [];
        foreach ($rows as $r) $out[$r['id']] = $r['brand'] . ' ' . $r['model'] . ' — ' . ($r['plate'] ?: 'sem placa');
        return $out;
    }

    public static function maintenanceHistory(int $vehicleId): array
    {
        return Database::all(
            'SELECT wo.*, e.name AS mechanic_name FROM work_orders wo
             LEFT JOIN employees e ON e.id = wo.mechanic_id
             WHERE wo.vehicle_id = ? ORDER BY wo.created_at DESC',
            [$vehicleId]
        );
    }
}
