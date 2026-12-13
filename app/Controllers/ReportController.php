<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Database;
use App\Models\Part;

class ReportController extends AdminController
{
    protected string $module = 'reports';

    public function index(): void
    {
        $from = (string)$this->query('from', date('Y-m-01'));
        $to = (string)$this->query('to', date('Y-m-d'));
        $params = [$from, $to];

        $revenue = (float)Database::value(
            "SELECT COALESCE(SUM(total),0) FROM work_orders
             WHERE status IN ('concluida','entregue') AND DATE(finished_at) BETWEEN ? AND ?",
            $params
        );
        $osQty = (int)Database::value('SELECT COUNT(*) FROM work_orders WHERE DATE(created_at) BETWEEN ? AND ?', $params);
        $ticket = $osQty > 0 ? $revenue / max(1, (int)Database::value(
            "SELECT COUNT(*) FROM work_orders WHERE status IN ('concluida','entregue') AND DATE(finished_at) BETWEEN ? AND ?",
            $params
        )) : 0;
        $received = (float)Database::value(
            "SELECT COALESCE(SUM(paid_amount),0) FROM accounts WHERE type = 'receber' AND paid_at IS NOT NULL AND DATE(paid_at) BETWEEN ? AND ?",
            $params
        );
        $paid = (float)Database::value(
            "SELECT COALESCE(SUM(paid_amount),0) FROM accounts WHERE type = 'pagar' AND paid_at IS NOT NULL AND DATE(paid_at) BETWEEN ? AND ?",
            $params
        );
        $commissions = (float)Database::value('SELECT COALESCE(SUM(amount),0) FROM commissions WHERE DATE(created_at) BETWEEN ? AND ?', $params);
        $newClients = (int)Database::value('SELECT COUNT(*) FROM clients WHERE DATE(created_at) BETWEEN ? AND ?', $params);
        $appointments = (int)Database::value('SELECT COUNT(*) FROM appointments WHERE desired_date BETWEEN ? AND ?', $params);

        $byStatus = Database::all(
            'SELECT status, COUNT(*) AS qty, COALESCE(SUM(total),0) AS total FROM work_orders
             WHERE DATE(created_at) BETWEEN ? AND ? GROUP BY status ORDER BY qty DESC',
            $params
        );
        $topServices = Database::all(
            "SELECT woi.description, SUM(woi.qty) AS qty, SUM(woi.total) AS total
             FROM work_order_items woi JOIN work_orders wo ON wo.id = woi.work_order_id
             WHERE woi.type = 'servico' AND wo.status IN ('concluida','entregue') AND DATE(wo.finished_at) BETWEEN ? AND ?
             GROUP BY woi.description ORDER BY total DESC LIMIT 10",
            $params
        );
        $topParts = Database::all(
            "SELECT woi.description, SUM(woi.qty) AS qty, SUM(woi.total) AS total
             FROM work_order_items woi JOIN work_orders wo ON wo.id = woi.work_order_id
             WHERE woi.type = 'peca' AND wo.status IN ('concluida','entregue') AND DATE(wo.finished_at) BETWEEN ? AND ?
             GROUP BY woi.description ORDER BY total DESC LIMIT 10",
            $params
        );
        $stock = [
            'cost' => (float)Database::value('SELECT COALESCE(SUM(stock_qty * cost),0) FROM parts WHERE active = 1'),
            'price' => (float)Database::value('SELECT COALESCE(SUM(stock_qty * price),0) FROM parts WHERE active = 1'),
            'items' => (int)Database::value('SELECT COUNT(*) FROM parts WHERE active = 1'),
            'low' => Part::lowStock(),
        ];
        $this->view('reports/index', [
            'pageTitle' => 'Relatórios',
            'from' => $from,
            'to' => $to,
            'summary' => [
                'revenue' => $revenue,
                'os_qty' => $osQty,
                'ticket' => $ticket,
                'received' => $received,
                'paid' => $paid,
                'balance' => $received - $paid,
                'commissions' => $commissions,
                'new_clients' => $newClients,
                'appointments' => $appointments,
            ],
            'byStatus' => $byStatus,
            'topServices' => $topServices,
            'topParts' => $topParts,
            'stock' => $stock,
            'statusLabels' => \App\Core\Labels::OS_STATUS,
        ]);
    }
}
