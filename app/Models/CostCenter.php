<?php
namespace App\Models;

use App\Core\Model;

class CostCenter extends Model
{
    protected static string $table = 'cost_centers';
    protected static array $fillable = ['name'];
    protected static string $orderBy = 'name ASC';

    public static function options(...$args): array
    {
        $out = [];
        foreach (self::all('name') as $r) $out[$r['id']] = $r['name'];
        return $out;
    }
}
