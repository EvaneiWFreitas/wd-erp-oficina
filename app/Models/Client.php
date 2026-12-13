<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Client extends Model
{
    protected static string $table = 'clients';
    protected static array $fillable = [
        'code', 'name', 'person_type', 'document', 'rg_ie', 'birth_date', 'phone', 'whatsapp',
        'email', 'zip', 'address', 'number', 'complement', 'neighborhood', 'city', 'state', 'notes',
    ];
    protected static array $searchable = ['code', 'name', 'document', 'phone', 'whatsapp', 'email', 'city'];

    public static function nextCode(): string
    {
        $max = (int)Database::value("SELECT MAX(CAST(SUBSTRING(code,4) AS UNSIGNED)) FROM clients WHERE code LIKE 'CLI%'");
        return 'CLI' . str_pad((string)($max + 1), 4, '0', STR_PAD_LEFT);
    }

    public static function options(...$args): array
    {
        $rows = Database::all('SELECT id, code, name FROM clients ORDER BY name');
        $out = [];
        foreach ($rows as $r) $out[$r['id']] = $r['name'] . ' (' . $r['code'] . ')';
        return $out;
    }

    public static function history(int $clientId): array
    {
        return Database::all(
            'SELECT wo.*, v.brand, v.model, v.plate FROM work_orders wo
             JOIN vehicles v ON v.id = wo.vehicle_id
             WHERE wo.client_id = ? ORDER BY wo.created_at DESC',
            [$clientId]
        );
    }
}
