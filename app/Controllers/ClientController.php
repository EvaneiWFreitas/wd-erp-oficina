<?php
namespace App\Controllers;

use App\Core\Database;
use App\Models\Client;

class ClientController extends CrudController
{
    protected string $module = 'clients';
    protected string $title = 'Clientes';
    protected string $route = 'admin/clientes';
    protected string $modelClass = Client::class;
    protected string $singular = 'cliente';
    protected string $viewPrefix = 'crud';
    protected array $rules = [
        'name' => 'required|max:180',
        'email' => 'email|max:150',
        'birth_date' => 'date',
        'state' => 'max:2',
    ];

    protected function columns(): array
    {
        return [
            ['label' => 'Código', 'render' => fn($r) => '<a href="' . e(url($this->route . '/' . $r['id'])) . '" class="fw-semibold">' . e($r['code']) . '</a>'],
            ['label' => 'Cliente', 'render' => fn($r) => '<div class="fw-semibold">' . e($r['name']) . '</div><div class="small text-secondary">' . e($r['person_type']) . '</div>'],
            ['label' => 'Documento', 'render' => fn($r) => e($r['document'] ?: '—') . ($r['rg_ie'] ? '<div class="small text-secondary">' . e($r['rg_ie']) . '</div>' : '')],
            ['label' => 'Contato', 'render' => fn($r) => e($r['phone'] ?: '—') . ($r['whatsapp'] ? '<div class="small text-secondary"><i class="bi bi-whatsapp"></i> ' . e($r['whatsapp']) . '</div>' : '')],
            ['label' => 'Cidade/UF', 'render' => fn($r) => e(trim(($r['city'] ?: '—') . ($r['state'] ? '/' . $r['state'] : '')))],
            ['label' => 'Cadastro', 'render' => fn($r) => '<span class="small text-secondary">' . e(datebr($r['created_at'])) . '</span>'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nome completo / Razão social', 'required' => true, 'col' => 8, 'maxlength' => 180],
            ['name' => 'person_type', 'label' => 'Tipo de pessoa', 'type' => 'select', 'options' => ['PF' => 'Pessoa física', 'PJ' => 'Pessoa jurídica'], 'col' => 4],
            ['name' => 'document', 'label' => 'CPF / CNPJ', 'col' => 4],
            ['name' => 'rg_ie', 'label' => 'RG / Inscrição estadual', 'col' => 4],
            ['name' => 'birth_date', 'label' => 'Data de nascimento / fundação', 'type' => 'date', 'col' => 4],
            ['name' => 'phone', 'label' => 'Telefone', 'col' => 3],
            ['name' => 'whatsapp', 'label' => 'WhatsApp', 'col' => 3],
            ['name' => 'email', 'label' => 'E-mail', 'type' => 'email', 'col' => 6],
            ['name' => 'zip', 'label' => 'CEP', 'col' => 2],
            ['name' => 'address', 'label' => 'Endereço', 'col' => 6],
            ['name' => 'number', 'label' => 'Número', 'col' => 2],
            ['name' => 'complement', 'label' => 'Complemento', 'col' => 2],
            ['name' => 'neighborhood', 'label' => 'Bairro', 'col' => 4],
            ['name' => 'city', 'label' => 'Cidade', 'col' => 4],
            ['name' => 'state', 'label' => 'UF', 'col' => 2, 'maxlength' => 2],
            ['name' => 'notes', 'label' => 'Observações', 'type' => 'textarea', 'col' => 12],
        ];
    }

    protected function beforeSave(array $data, ?array $record): array
    {
        if (!$record) {
            $data['code'] = Client::nextCode();
        }
        if ($data['birth_date'] === '') $data['birth_date'] = null;
        return $data;
    }

    protected function afterSave(int $id, array $data, ?array $record): void
    {
        $this->redirect($this->route . '/' . $id);
    }

    public function show(string $id): void
    {
        $client = Client::find((int)$id);
        if (!$client) {
            flash('danger', 'Cliente não encontrado.');
            $this->redirect($this->route);
        }
        $vehicles = Database::all('SELECT * FROM vehicles WHERE client_id = ? ORDER BY brand, model', [(int)$id]);
        $orders = Database::all(
            'SELECT wo.*, v.brand, v.model, v.plate FROM work_orders wo JOIN vehicles v ON v.id = wo.vehicle_id WHERE wo.client_id = ? ORDER BY wo.id DESC LIMIT 30',
            [(int)$id]
        );
        $accounts = Database::all('SELECT * FROM accounts WHERE client_id = ? ORDER BY id DESC LIMIT 15', [(int)$id]);
        $this->view('clients/show', [
            'pageTitle' => 'Cliente',
            'client' => $client,
            'vehicles' => $vehicles,
            'orders' => $orders,
            'accounts' => $accounts,
        ]);
    }
}
