<?php
namespace App\Models;

use App\Core\Model;

class Supplier extends Model
{
    protected static string $table = 'suppliers';
    protected static array $fillable = ['name', 'document', 'phone', 'whatsapp', 'email', 'zip', 'address', 'city', 'state', 'notes'];
    protected static array $searchable = ['name', 'document', 'phone', 'email', 'city'];
    protected static string $orderBy = 'name ASC';

    public static function options(...$args): array
    {
        $out = [];
        foreach (self::all('name') as $s) $out[$s['id']] = $s['name'];
        return $out;
    }
}
