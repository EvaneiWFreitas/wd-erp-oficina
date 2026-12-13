<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Part extends Model
{
    protected static string $table = 'parts';
    protected static array $fillable = [
        'code', 'barcode', 'name', 'category', 'brand', 'manufacturer', 'supplier_id',
        'cost', 'price', 'stock_qty', 'min_stock', 'location', 'active',
    ];
    protected static array $searchable = ['code', 'barcode', 'name', 'category', 'brand', 'manufacturer'];
    protected static string $orderBy = 'name ASC';

    public static function lowStock(): array
    {
        return Database::all('SELECT * FROM parts WHERE active = 1 AND stock_qty <= min_stock ORDER BY stock_qty ASC, name');
    }

    public static function nextCode(): string
    {
        $max = (int)Database::value("SELECT MAX(CAST(SUBSTRING(code,4) AS UNSIGNED)) FROM parts WHERE code LIKE 'PEC%'");
        return 'PEC' . str_pad((string)($max + 1), 4, '0', STR_PAD_LEFT);
    }

    public static function adjustStock(int $partId, float $qty, string $type, float $unitCost = 0, string $reason = '', ?string $refType = null, ?int $refId = null, ?int $userId = null): void
    {
        $part = self::find($partId);
        if (!$part) throw new \RuntimeException('Peça não encontrada.');
        $delta = $type === 'saida' ? -abs($qty) : abs($qty);
        if ($type === 'ajuste') $delta = $qty;
        $newQty = (float)$part['stock_qty'] + $delta;
        if ($newQty < 0) throw new \RuntimeException('Estoque insuficiente para a peça "' . $part['name'] . '". Disponível: ' . $part['stock_qty']);
        Database::transaction(function () use ($partId, $qty, $type, $unitCost, $reason, $refType, $refId, $userId, $newQty) {
            Database::update('parts', ['stock_qty' => $newQty], 'id = ?', [$partId]);
            Database::insert('stock_movements', [
                'part_id' => $partId,
                'type' => $type,
                'qty' => abs($qty),
                'unit_cost' => $unitCost,
                'reason' => $reason,
                'ref_type' => $refType,
                'ref_id' => $refId,
                'user_id' => $userId,
            ]);
        });
    }

    public static function movements(int $partId, int $limit = 100): array
    {
        return Database::all(
            'SELECT sm.*, u.name AS user_name FROM stock_movements sm
             LEFT JOIN users u ON u.id = sm.user_id
             WHERE sm.part_id = ? ORDER BY sm.id DESC LIMIT ' . (int)$limit,
            [$partId]
        );
    }
}
