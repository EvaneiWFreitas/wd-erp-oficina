<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Appointment extends Model
{
    protected static string $table = 'appointments';
    protected static array $fillable = [
        'name', 'phone', 'whatsapp', 'email', 'vehicle_type', 'brand', 'model', 'service',
        'desired_date', 'desired_time', 'description', 'status', 'admin_notes',
    ];
    protected static array $searchable = ['name', 'phone', 'whatsapp', 'brand', 'model', 'service', 'desired_date'];

    public static function forDate(string $date): array
    {
        return Database::all('SELECT * FROM appointments WHERE desired_date = ? AND status NOT IN (?,?) ORDER BY desired_time', [$date, 'rejeitado', 'cancelado']);
    }

    public static function upcoming(int $days = 7): array
    {
        return Database::all(
            "SELECT * FROM appointments WHERE desired_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY) AND status IN ('pendente','aprovado','confirmado') ORDER BY desired_date, desired_time",
            [$days]
        );
    }

    public static function pendingCount(): int
    {
        return (int)Database::value("SELECT COUNT(*) FROM appointments WHERE status = 'pendente'");
    }
}
