<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Database;
use App\Models\User;

class AuditController extends AdminController
{
    protected string $module = 'audit';

    public function index(): void
    {
        $q = trim((string)$this->query('q', ''));
        $moduleFilter = (string)$this->query('modulo', '');
        $userId = (int)$this->query('usuario', 0);
        $from = (string)$this->query('from', '');
        $to = (string)$this->query('to', '');
        $page = $this->page();
        $perPage = $this->perPage();

        $where = [];
        $params = [];
        if ($q !== '') {
            $where[] = '(a.details LIKE ? OR a.action LIKE ?)';
            array_push($params, "%$q%", "%$q%");
        }
        if ($moduleFilter !== '') {
            $where[] = 'a.module = ?';
            $params[] = $moduleFilter;
        }
        if ($userId > 0) {
            $where[] = 'a.user_id = ?';
            $params[] = $userId;
        }
        if ($from !== '') {
            $where[] = 'DATE(a.created_at) >= ?';
            $params[] = $from;
        }
        if ($to !== '') {
            $where[] = 'DATE(a.created_at) <= ?';
            $params[] = $to;
        }
        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $total = (int)Database::value('SELECT COUNT(*) FROM audit_logs a' . $whereSql, $params);
        $offset = ($page - 1) * $perPage;
        $rows = Database::all(
            'SELECT a.*, u.name AS user_name FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id' . $whereSql .
            ' ORDER BY a.id DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset,
            $params
        );
        $modules = array_column(Database::all("SELECT DISTINCT module FROM audit_logs WHERE module IS NOT NULL AND module <> '' ORDER BY module"), 'module');

        $this->view('audit/index', [
            'pageTitle' => 'Auditoria',
            'rows' => $rows,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'q' => $q,
            'moduleFilter' => $moduleFilter,
            'userId' => $userId,
            'from' => $from,
            'to' => $to,
            'modules' => $modules,
            'users' => User::all('name ASC'),
        ]);
    }
}
