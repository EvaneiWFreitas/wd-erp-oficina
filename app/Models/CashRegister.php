<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class CashRegister extends Model
{
    protected static string $table = 'cash_registers';
    protected static array $fillable = ['opened_by', 'opened_at', 'opening_balance', 'closed_by', 'closed_at', 'closing_balance', 'status', 'notes'];

    public static function current(): ?array
    {
        return Database::first("SELECT * FROM cash_registers WHERE status = 'aberto' ORDER BY id DESC LIMIT 1");
    }

    public static function summary(int $id): array
    {
        $in = (float)Database::value('SELECT COALESCE(SUM(amount),0) FROM cash_movements WHERE cash_register_id = ? AND type = ?', [$id, 'entrada']);
        $out = (float)Database::value('SELECT COALESCE(SUM(amount),0) FROM cash_movements WHERE cash_register_id = ? AND type = ?', [$id, 'saida']);
        $opening = (float)Database::value('SELECT opening_balance FROM cash_registers WHERE id = ?', [$id]);
        return ['in' => $in, 'out' => $out, 'opening' => $opening, 'balance' => $opening + $in - $out];
    }
}
