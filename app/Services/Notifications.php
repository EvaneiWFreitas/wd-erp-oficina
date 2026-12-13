<?php
namespace App\Services;

use App\Core\Database;
use App\Core\License;

class Notifications
{
    public static function all(): array
    {
        $items = [];
        $overdue = (int)Database::value("SELECT COUNT(*) FROM accounts WHERE status IN ('aberto','parcial') AND due_date < CURDATE()");
        if ($overdue > 0) {
            $items[] = ['icon' => 'exclamation-triangle', 'color' => 'danger', 'text' => $overdue . ' conta(s) financeira(s) vencida(s)', 'url' => 'admin/financeiro/contas-pagar?status=vencida'];
        }
        $low = (int)Database::value('SELECT COUNT(*) FROM parts WHERE active = 1 AND stock_qty <= min_stock');
        if ($low > 0) {
            $items[] = ['icon' => 'box-seam', 'color' => 'warning', 'text' => $low . ' peça(s) com estoque baixo', 'url' => 'admin/estoque?low=1'];
        }
        $appointments = (int)Database::value("SELECT COUNT(*) FROM appointments WHERE status = 'pendente'");
        if ($appointments > 0) {
            $items[] = ['icon' => 'calendar-check', 'color' => 'info', 'text' => $appointments . ' agendamento(s) aguardando aprovação', 'url' => 'admin/agendamentos'];
        }
        $status = License::status();
        $warnDays = (int)setting('license_warning_days', 15);
        if ($status['valid'] && $status['expires_at'] !== null && $status['remaining_days'] <= $warnDays) {
            $items[] = ['icon' => 'shield-exclamation', 'color' => 'warning', 'text' => 'Licença vence em ' . $status['remaining_days'] . ' dia(s)', 'url' => 'admin/licenca'];
        }
        if (!$status['valid']) {
            $items[] = ['icon' => 'shield-x', 'color' => 'danger', 'text' => 'Licença inválida: ' . $status['reason'], 'url' => 'licenca'];
        }
        return $items;
    }

    public static function count(): int
    {
        return count(self::all());
    }
}
