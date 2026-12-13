<?php
namespace App\Core;

abstract class Model
{
    protected static string $table = '';
    protected static array $fillable = [];
    protected static array $searchable = [];
    protected static string $orderBy = 'id DESC';

    public static function table(): string
    {
        return static::$table;
    }

    public static function find(int $id): ?array
    {
        return Database::first('SELECT * FROM `' . static::$table . '` WHERE id = ?', [$id]);
    }

    public static function all(string $order = ''): array
    {
        $order = $order ?: static::$orderBy;
        return Database::all('SELECT * FROM `' . static::$table . '` ORDER BY ' . $order);
    }

    public static function create(array $data): int
    {
        return Database::insert(static::$table, static::filter($data));
    }

    public static function updateRow(int $id, array $data): void
    {
        $data = static::filter($data);
        if (!$data) return;
        Database::update(static::$table, $data, 'id = ?', [$id]);
    }

    public static function deleteRow(int $id): void
    {
        Database::run('DELETE FROM `' . static::$table . '` WHERE id = ?', [$id]);
    }

    public static function filter(array $data): array
    {
        if (!static::$fillable) return $data;
        return array_intersect_key($data, array_flip(static::$fillable));
    }

    public static function paginate(int $page, int $perPage, string $search = '', array $extraWhere = [], array $extraParams = []): array
    {
        $page = max(1, $page);
        $where = $extraWhere;
        $params = $extraParams;
        if ($search !== '' && static::$searchable) {
            $parts = [];
            foreach (static::$searchable as $col) {
                $parts[] = "`$col` LIKE ?";
                $params[] = '%' . $search . '%';
            }
            $where[] = '(' . implode(' OR ', $parts) . ')';
        }
        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $total = (int)Database::value('SELECT COUNT(*) FROM `' . static::$table . '`' . $whereSql, $params);
        $offset = ($page - 1) * $perPage;
        $rows = Database::all('SELECT * FROM `' . static::$table . '`' . $whereSql . ' ORDER BY ' . static::$orderBy . ' LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset, $params);
        return ['rows' => $rows, 'total' => $total, 'page' => $page, 'per_page' => $perPage];
    }

    public static function options(string $label = 'name', string $value = 'id', string $where = '', array $params = []): array
    {
        $sql = 'SELECT * FROM `' . static::$table . '`' . ($where ? ' WHERE ' . $where : '') . ' ORDER BY ' . $label;
        $rows = Database::all($sql, $params);
        $out = [];
        foreach ($rows as $row) {
            $out[$row[$value]] = $row[$label];
        }
        return $out;
    }

    public static function countAll(): int
    {
        return (int)Database::value('SELECT COUNT(*) FROM `' . static::$table . '`');
    }
}
