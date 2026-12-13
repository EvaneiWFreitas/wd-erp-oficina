<?php
namespace App\Core;

class Audit
{
    public static function log(string $action, string $module = '', ?int $recordId = null, string $details = ''): void
    {
        try {
            Database::insert('audit_logs', [
                'user_id' => Auth::id(),
                'action' => $action,
                'module' => $module,
                'record_id' => $recordId,
                'details' => $details,
                'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        } catch (\Throwable $e) {
            // Nunca interromper a operação por falha de auditoria
        }
    }
}
