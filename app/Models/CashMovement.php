<?php
namespace App\Models;

use App\Core\Model;

class CashMovement extends Model
{
    protected static string $table = 'cash_movements';
    protected static array $fillable = ['cash_register_id', 'type', 'description', 'amount', 'payment_method', 'ref_type', 'ref_id', 'user_id'];

    public static function byRegister(int $registerId): array
    {
        return \App\Core\Database::all(
            'SELECT cm.*, u.name AS user_name FROM cash_movements cm LEFT JOIN users u ON u.id = cm.user_id WHERE cm.cash_register_id = ? ORDER BY cm.id DESC',
            [$registerId]
        );
    }
}
