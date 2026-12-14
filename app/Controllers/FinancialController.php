<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Labels;
use App\Core\Validator;
use App\Models\Account;
use App\Models\CashMovement;
use App\Models\CashRegister;
use App\Models\Client;
use App\Models\CostCenter;
use App\Models\FinancialCategory;
use App\Models\Supplier;

class FinancialController extends AdminController
{
    protected string $module = 'financial';

    public function receivables(): void
    {
        $this->accounts('receber');
    }

    public function payables(): void
    {
        $this->accounts('pagar');
    }

    private function accounts(string $type): void
    {
        $q = trim((string)$this->query('q', ''));
        $status = (string)$this->query('status', '');
        $from = (string)$this->query('from', '');
        $to = (string)$this->query('to', '');
        $result = Account::searchPaginated($type, $this->page(), $this->perPage(), $q, $status, $from, $to);
        $this->view('financial/accounts', [
            'pageTitle' => $type === 'receber' ? 'Contas a Receber' : 'Contas a Pagar',
            'type' => $type,
            'result' => $result,
            'q' => $q,
            'status' => $status,
            'from' => $from,
            'to' => $to,
            'totals' => Account::totals($type, $from ?: null, $to ?: null),
            'statuses' => Labels::ACCOUNT_STATUS,
            'cashRegister' => CashRegister::current(),
        ]);
    }

    public function create(): void
    {
        $type = (string)$this->query('type', 'receber');
        if (!in_array($type, ['receber', 'pagar'], true)) $type = 'receber';
        $this->form(null, $type);
    }

    public function edit(string $id): void
    {
        $account = $this->loadAccount($id);
        if ($account['status'] === 'pago') {
            flash('danger', 'Contas quitadas não podem ser editadas.');
            $this->redirect($this->listRoute($account['type']));
        }
        $this->form($account, $account['type']);
    }

    private function form(?array $account, string $type): void
    {
        $this->view('financial/account_form', [
            'pageTitle' => ($account ? 'Editar conta' : 'Nova conta') . ' — ' . ($type === 'receber' ? 'a receber' : 'a pagar'),
            'account' => $account,
            'type' => $type,
            'categories' => FinancialCategory::options($type === 'receber' ? 'receita' : 'despesa'),
            'costCenters' => CostCenter::options(),
            'clients' => Client::options(),
            'suppliers' => Supplier::options(),
        ]);
    }

    public function store(): void
    {
        $this->requirePost();
        $type = (string)$this->post('type', 'receber');
        if (!in_array($type, ['receber', 'pagar'], true)) $type = 'receber';
        $data = $this->collect($type);
        $errors = Validator::validate(array_merge($data, ['amount' => $this->post('amount', '')]), [
            'description' => 'required|max:200',
            'amount' => 'required|numeric',
            'due_date' => 'required|date',
        ]);
        if ($errors) {
            keep_old($_POST);
            flash('danger', implode('<br>', array_values($errors)));
            $this->redirect('admin/financeiro/conta/nova?type=' . $type);
        }
        $id = Account::create(array_merge($data, ['created_by' => Auth::id()]));
        Audit::log('criar', 'financial', $id, 'Conta ' . $type . ' criada: ' . $data['description']);
        flash('success', 'Conta cadastrada com sucesso.');
        $this->redirect($this->listRoute($type));
    }

    public function update(string $id): void
    {
        $this->requirePost();
        $account = $this->loadAccount($id);
        $type = $account['type'];
        $data = $this->collect($type);
        $errors = Validator::validate(array_merge($data, ['amount' => $this->post('amount', '')]), [
            'description' => 'required|max:200',
            'amount' => 'required|numeric',
            'due_date' => 'required|date',
        ]);
        if ($errors) {
            keep_old($_POST);
            flash('danger', implode('<br>', array_values($errors)));
            $this->redirect('admin/financeiro/contas/' . $id . '/editar');
        }
        if ((float)$data['amount'] < (float)$account['paid_amount']) {
            flash('danger', 'O valor da conta não pode ser menor que o já pago/recebido.');
            $this->redirect('admin/financeiro/contas/' . $id . '/editar');
        }
        Account::updateRow((int)$id, $data);
        Audit::log('editar', 'financial', (int)$id, 'Conta editada: ' . $data['description']);
        flash('success', 'Conta atualizada.');
        $this->redirect($this->listRoute($type));
    }

    private function collect(string $type): array
    {
        $status = (string)$this->post('status', 'aberto');
        if (!isset(Labels::ACCOUNT_STATUS[$status]) || in_array($status, ['pago'], true)) $status = 'aberto';
        return [
            'type' => $type,
            'description' => trim((string)$this->post('description', '')),
            'category_id' => $this->post('category_id') ? (int)$this->post('category_id') : null,
            'cost_center_id' => $this->post('cost_center_id') ? (int)$this->post('cost_center_id') : null,
            'client_id' => $type === 'receber' && $this->post('client_id') ? (int)$this->post('client_id') : null,
            'supplier_id' => $type === 'pagar' && $this->post('supplier_id') ? (int)$this->post('supplier_id') : null,
            'amount' => parse_money($this->post('amount', 0)),
            'due_date' => (string)$this->post('due_date', date('Y-m-d')),
            'payment_method' => $this->post('payment_method') ?: null,
            'status' => $status,
            'notes' => trim((string)$this->post('notes', '')),
        ];
    }

    public function pay(string $id): void
    {
        $this->requirePost();
        $account = $this->loadAccount($id);
        try {
            $amount = parse_money($this->post('amount', 0));
            $register = CashRegister::current();
            Account::registerPayment((int)$id, $amount, $this->post('payment_method') ?: null, $register['id'] ?? null);
            Audit::log('baixa', 'financial', (int)$id, 'Baixa de ' . money($amount));
            flash('success', 'Baixa registrada com sucesso.');
        } catch (\Throwable $e) {
            flash('danger', $e->getMessage());
        }
        $this->redirect($this->listRoute($account['type']));
    }

    public function cancel(string $id): void
    {
        $this->requirePost();
        $account = $this->loadAccount($id);
        if ((float)$account['paid_amount'] > 0) {
            flash('danger', 'Contas com valores já pagos/recebidos não podem ser canceladas.');
            $this->redirect($this->listRoute($account['type']));
        }
        Account::updateRow((int)$id, ['status' => 'cancelado']);
        Audit::log('cancelar', 'financial', (int)$id, 'Conta cancelada');
        flash('success', 'Conta cancelada.');
        $this->redirect($this->listRoute($account['type']));
    }

    public function destroy(string $id): void
    {
        $this->requirePost();
        $account = $this->loadAccount($id);
        $paid = (float)$account['paid_amount'];
        if ($paid > 0) {
            $moved = (int)Database::value("SELECT COUNT(*) FROM cash_movements WHERE ref_type = 'account' AND ref_id = ?", [(int)$id]);
            Database::transaction(function () use ($id) {
                Database::run("DELETE FROM cash_movements WHERE ref_type = 'account' AND ref_id = ?", [(int)$id]);
                Database::run('DELETE FROM accounts WHERE id = ?', [(int)$id]);
            });
            Audit::log('excluir', 'financial', (int)$id, 'Conta excluída com ' . money($paid) . ' já movimentado' . ($moved ? ' (' . $moved . ' movimento(s) de caixa removido(s))' : ''));
            flash('success', 'Conta excluída.' . ($moved ? ' Os movimentos de caixa vinculados também foram removidos.' : ''));
        } else {
            Account::deleteRow((int)$id);
            Audit::log('excluir', 'financial', (int)$id, 'Conta excluída');
            flash('success', 'Conta excluída.');
        }
        $this->redirect($this->listRoute($account['type']));
    }

    public function flow(): void
    {
        $from = (string)$this->query('from', date('Y-m-01'));
        $to = (string)$this->query('to', date('Y-m-d'));
        $rows = Database::all(
            "SELECT DATE(paid_at) AS day, type, COUNT(*) AS qty, SUM(paid_amount) AS total
             FROM accounts
             WHERE paid_at IS NOT NULL AND DATE(paid_at) BETWEEN ? AND ?
             GROUP BY DATE(paid_at), type ORDER BY day DESC",
            [$from, $to]
        );
        $days = [];
        foreach ($rows as $r) {
            $days[$r['day']][$r['type']] = ['qty' => (int)$r['qty'], 'total' => (float)$r['total']];
        }
        $this->view('financial/flow', [
            'pageTitle' => 'Fluxo de Caixa',
            'from' => $from,
            'to' => $to,
            'days' => $days,
            'totals' => [
                'receber' => Account::totals('receber', $from, $to),
                'pagar' => Account::totals('pagar', $from, $to),
            ],
            'cashRegister' => CashRegister::current(),
        ]);
    }

    public function cash(): void
    {
        $register = CashRegister::current();
        $history = Database::all(
            'SELECT cr.*, uo.name AS opened_by_name, uc.name AS closed_by_name
             FROM cash_registers cr
             LEFT JOIN users uo ON uo.id = cr.opened_by
             LEFT JOIN users uc ON uc.id = cr.closed_by
             ORDER BY cr.id DESC LIMIT 15'
        );
        $this->view('financial/cash', [
            'pageTitle' => 'Caixa',
            'register' => $register,
            'summary' => $register ? CashRegister::summary((int)$register['id']) : null,
            'movements' => $register ? CashMovement::byRegister((int)$register['id']) : [],
            'history' => $history,
        ]);
    }

    public function openCash(): void
    {
        $this->requirePost();
        if (CashRegister::current()) {
            flash('danger', 'Já existe um caixa aberto.');
            $this->redirect('admin/financeiro/caixa');
        }
        $id = CashRegister::create([
            'opened_by' => Auth::id(),
            'opened_at' => now_db(),
            'opening_balance' => parse_money($this->post('opening_balance', 0)),
            'status' => 'aberto',
            'notes' => trim((string)$this->post('notes', '')),
        ]);
        Audit::log('abrir', 'cash', $id, 'Caixa aberto com ' . money(parse_money($this->post('opening_balance', 0))));
        flash('success', 'Caixa aberto com sucesso.');
        $this->redirect('admin/financeiro/caixa');
    }

    public function moveCash(): void
    {
        $this->requirePost();
        $register = CashRegister::current();
        if (!$register) {
            flash('danger', 'Abra o caixa antes de lançar movimentações.');
            $this->redirect('admin/financeiro/caixa');
        }
        $type = (string)$this->post('type', 'entrada');
        if (!in_array($type, ['entrada', 'saida'], true)) $type = 'entrada';
        $amount = parse_money($this->post('amount', 0));
        $description = trim((string)$this->post('description', ''));
        if ($amount <= 0 || $description === '') {
            flash('danger', 'Informe descrição e valor válidos.');
            $this->redirect('admin/financeiro/caixa');
        }
        Database::insert('cash_movements', [
            'cash_register_id' => (int)$register['id'],
            'type' => $type,
            'description' => mb_substr($description, 0, 200),
            'amount' => $amount,
            'payment_method' => $this->post('payment_method') ?: 'dinheiro',
            'user_id' => Auth::id(),
        ]);
        Audit::log('movimento', 'cash', (int)$register['id'], $type . ': ' . $description . ' ' . money($amount));
        flash('success', 'Movimentação de caixa registrada.');
        $this->redirect('admin/financeiro/caixa');
    }

    public function closeCash(): void
    {
        $this->requirePost();
        $register = CashRegister::current();
        if (!$register) {
            flash('danger', 'Não há caixa aberto.');
            $this->redirect('admin/financeiro/caixa');
        }
        $summary = CashRegister::summary((int)$register['id']);
        $closing = $this->post('closing_balance') !== '' ? parse_money($this->post('closing_balance')) : $summary['balance'];
        Database::update('cash_registers', [
            'closed_by' => Auth::id(),
            'closed_at' => now_db(),
            'closing_balance' => $closing,
            'status' => 'fechado',
            'notes' => trim((string)$this->post('notes', $register['notes'] ?: '')),
        ], 'id = ?', [(int)$register['id']]);
        Audit::log('fechar', 'cash', (int)$register['id'], 'Caixa fechado com saldo ' . money($closing));
        flash('success', 'Caixa fechado. Saldo informado: ' . money($closing) . ' · saldo do sistema: ' . money($summary['balance']) . '.');
        $this->redirect('admin/financeiro/caixa');
    }

    public function showRegister(string $id): void
    {
        $register = Database::first(
            'SELECT cr.*, uo.name AS opened_by_name, uc.name AS closed_by_name
             FROM cash_registers cr
             LEFT JOIN users uo ON uo.id = cr.opened_by
             LEFT JOIN users uc ON uc.id = cr.closed_by
             WHERE cr.id = ?',
            [(int)$id]
        );
        if (!$register) {
            flash('danger', 'Caixa não encontrado.');
            $this->redirect('admin/financeiro/caixa');
        }
        $this->view('financial/cash_show', [
            'pageTitle' => 'Caixa #' . $register['id'],
            'register' => $register,
            'summary' => CashRegister::summary((int)$id),
            'movements' => CashMovement::byRegister((int)$id),
        ]);
    }

    public function destroyRegister(string $id): void
    {
        $this->requirePost();
        $register = Database::first('SELECT * FROM cash_registers WHERE id = ?', [(int)$id]);
        if (!$register) {
            flash('danger', 'Caixa não encontrado.');
            $this->redirect('admin/financeiro/caixa');
        }
        if ($register['status'] === 'aberto') {
            flash('danger', 'Feche o caixa antes de excluí-lo.');
            $this->redirect('admin/financeiro/caixa');
        }
        Database::transaction(function () use ($id) {
            Database::run('DELETE FROM cash_registers WHERE id = ?', [(int)$id]);
        });
        Audit::log('excluir', 'cash', (int)$id, 'Caixa #' . $id . ' excluído com suas movimentações');
        flash('success', 'Caixa #' . (int)$id . ' excluído.');
        $this->redirect('admin/financeiro/caixa');
    }

    private function loadAccount(string $id): array
    {
        $account = Account::find((int)$id);
        if (!$account) {
            flash('danger', 'Conta não encontrada.');
            $this->redirect('admin/financeiro/contas-receber');
        }
        return $account;
    }

    private function listRoute(string $type): string
    {
        return $type === 'pagar' ? 'admin/financeiro/contas-pagar' : 'admin/financeiro/contas-receber';
    }
}
