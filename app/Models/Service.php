<?php
namespace App\Models;

use App\Core\Model;

class Service extends Model
{
    protected static string $table = 'services';
    protected static array $fillable = ['name', 'category', 'description', 'price', 'duration_min', 'active'];
    protected static array $searchable = ['name', 'category', 'description'];
    protected static string $orderBy = 'name ASC';

    public static function options(...$args): array
    {
        $out = [];
        foreach (self::all('name') as $s) $out[$s['id']] = $s['name'] . ' — ' . money($s['price']);
        return $out;
    }
}
