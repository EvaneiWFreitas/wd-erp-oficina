<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Employee extends Model
{
    protected static string $table = 'employees';
    protected static array $fillable = [
        'name', 'photo_path', 'cpf', 'phone', 'email', 'address', 'position', 'hire_date', 'status',
        'specialty', 'is_mechanic', 'commission_pct', 'user_id', 'notes',
    ];
    protected static array $searchable = ['name', 'cpf', 'phone', 'email', 'position', 'specialty'];
    protected static string $orderBy = 'name ASC';

    public static function mechanics(): array
    {
        return Database::all("SELECT * FROM employees WHERE is_mechanic = 1 AND status = 'ativo' ORDER BY name");
    }

    public static function mechanicOptions(): array
    {
        $out = [];
        foreach (self::mechanics() as $m) $out[$m['id']] = $m['name'] . ($m['specialty'] ? ' — ' . $m['specialty'] : '');
        return $out;
    }
}
