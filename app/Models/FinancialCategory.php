<?php
namespace App\Models;

use App\Core\Model;

class FinancialCategory extends Model
{
    protected static string $table = 'financial_categories';
    protected static array $fillable = ['name', 'type'];
    protected static string $orderBy = 'name ASC';

    public static function options(...$args): array
    {
        $type = (string)($args[0] ?? '');
        $rows = $type !== ''
            ? \App\Core\Database::all('SELECT * FROM financial_categories WHERE type = ? ORDER BY name', [$type])
            : self::all('name');
        $out = [];
        foreach ($rows as $r) $out[$r['id']] = $r['name'];
        return $out;
    }
}
