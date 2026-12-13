<?php
namespace App\Services;

use App\Core\Database;
use App\Models\Appointment;
use App\Models\Part;

class DashboardService
{
    public static function stats(): array
    {
        $today = date('Y-m-d');
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');

        $stats = [
            'clients' => (int)Database::value('SELECT COUNT(*) FROM clients'),
            'vehicles' => (int)Database::value('SELECT COUNT(*) FROM vehicles WHERE category = ?', ['automovel']),
            'motorcycles' => (int)Database::value('SELECT COUNT(*) FROM vehicles WHERE category = ?', ['motocicleta']),
            'os_open' => (int)Database::value("SELECT COUNT(*) FROM work_orders WHERE status NOT IN ('entregue','cancelada')"),
            'os_done' => (int)Database::value("SELECT COUNT(*) FROM work_orders WHERE status IN ('concluida','aguardando_retirada','entregue')"),
            'in_progress' => (int)Database::value("SELECT COUNT(*) FROM work_orders WHERE status IN ('em_manutencao','em_testes','em_diagnostico','aguardando_pecas','aguardando_execucao')"),
            'appointments_today' => (int)Database::value('SELECT COUNT(*) FROM appointments WHERE desired_date = ? AND status NOT IN (?,?)', [$today, 'cancelado', 'rejeitado']),
            'revenue_today' => (float)Database::value("SELECT COALESCE(SUM(paid_amount),0) FROM accounts WHERE type = 'receber' AND DATE(COALESCE(paid_at, created_at)) = ?", [$today]),
            'revenue_month' => (float)Database::value("SELECT COALESCE(SUM(paid_amount),0) FROM accounts WHERE type = 'receber' AND COALESCE(paid_at, created_at) BETWEEN ? AND ?", [$monthStart . ' 00:00:00', $monthEnd . ' 23:59:59']),
            'expenses_month' => (float)Database::value("SELECT COALESCE(SUM(paid_amount),0) FROM accounts WHERE type = 'pagar' AND COALESCE(paid_at, created_at) BETWEEN ? AND ?", [$monthStart . ' 00:00:00', $monthEnd . ' 23:59:59']),
            'receivable_open' => (float)Database::value("SELECT COALESCE(SUM(amount - paid_amount),0) FROM accounts WHERE type = 'receber' AND status IN ('aberto','parcial')"),
            'overdue' => (float)Database::value("SELECT COALESCE(SUM(amount - paid_amount),0) FROM accounts WHERE type IN ('receber','pagar') AND status IN ('aberto','parcial') AND due_date < CURDATE()"),
            'low_stock' => count(Part::lowStock()),
            'pending_appointments' => Appointment::pendingCount(),
            'budgets_open' => (int)Database::value("SELECT COUNT(*) FROM budgets WHERE status IN ('aberto','enviado')"),
        ];
        $stats['profit_month'] = $stats['revenue_month'] - $stats['expenses_month'];
        return $stats;
    }

    public static function monthlyRevenue(): array
    {
        $labels = [];
        $revenue = [];
        $expenses = [];
        for ($i = 11; $i >= 0; $i--) {
            $start = date('Y-m-01', strtotime("-$i months"));
            $end = date('Y-m-t', strtotime("-$i months"));
            $labels[] = date('m/Y', strtotime($start));
            $revenue[] = (float)Database::value(
                "SELECT COALESCE(SUM(paid_amount),0) FROM accounts WHERE type='receber' AND COALESCE(paid_at, created_at) BETWEEN ? AND ?",
                [$start . ' 00:00:00', $end . ' 23:59:59']
            );
            $expenses[] = (float)Database::value(
                "SELECT COALESCE(SUM(paid_amount),0) FROM accounts WHERE type='pagar' AND COALESCE(paid_at, created_at) BETWEEN ? AND ?",
                [$start . ' 00:00:00', $end . ' 23:59:59']
            );
        }
        return ['labels' => $labels, 'revenue' => $revenue, 'expenses' => $expenses];
    }

    public static function osByStatus(): array
    {
        $rows = Database::all('SELECT status, COUNT(*) AS total FROM work_orders GROUP BY status');
        $out = [];
        foreach ($rows as $r) $out[\App\Core\Labels::status($r['status'])] = (int)$r['total'];
        return $out;
    }

    public static function topServices(int $limit = 6): array
    {
        return Database::all(
            "SELECT description, COUNT(*) AS total, SUM(total) AS amount FROM work_order_items
             WHERE type = 'servico' GROUP BY description ORDER BY total DESC LIMIT " . (int)$limit
        );
    }

    public static function topMechanics(int $limit = 5): array
    {
        return Database::all(
            "SELECT e.name, COUNT(wo.id) AS total, COALESCE(SUM(wo.total),0) AS amount
             FROM work_orders wo JOIN employees e ON e.id = wo.mechanic_id
             WHERE wo.status IN ('concluida','aguardando_retirada','entregue')
             GROUP BY e.id, e.name ORDER BY total DESC LIMIT " . (int)$limit
        );
    }

    public static function recentOrders(int $limit = 8): array
    {
        return Database::all(
            'SELECT wo.*, c.name AS client_name, v.brand, v.model, v.plate FROM work_orders wo
             JOIN clients c ON c.id = wo.client_id JOIN vehicles v ON v.id = wo.vehicle_id
             ORDER BY wo.id DESC LIMIT ' . (int)$limit
        );
    }
}
