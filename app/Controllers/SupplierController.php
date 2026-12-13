<?php
namespace App\Controllers;

use App\Models\Supplier;

class SupplierController extends CrudController
{
    protected string $module = 'suppliers';
    protected string $title = 'Fornecedores';
    protected string $route = 'admin/fornecedores';
    protected string $modelClass = Supplier::class;
    protected string $singular = 'fornecedor';
    protected array $rules = [
        'name' => 'required|max:150',
        'email' => 'email',
    ];

    protected function columns(): array
    {
        return [
            ['label' => 'Fornecedor', 'render' => fn($r) => '<div class="fw-semibold">' . e($r['name']) . '</div><div class="small text-secondary">' . e($r['document'] ?: '') . '</div>'],
            ['label' => 'Contato', 'render' => fn($r) => e($r['phone'] ?: '—') . ($r['whatsapp'] ? '<div class="small text-secondary">' . e($r['whatsapp']) . '</div>' : '')],
            ['label' => 'E-mail', 'render' => fn($r) => e($r['email'] ?: '—')],
            ['label' => 'Cidade/UF', 'render' => fn($r) => e(trim(($r['city'] ?: '—') . ($r['state'] ? '/' . $r['state'] : '')))],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nome / Razão social', 'required' => true, 'col' => 8],
            ['name' => 'document', 'label' => 'CPF / CNPJ', 'col' => 4],
            ['name' => 'phone', 'label' => 'Telefone', 'col' => 4],
            ['name' => 'whatsapp', 'label' => 'WhatsApp', 'col' => 4],
            ['name' => 'email', 'label' => 'E-mail', 'type' => 'email', 'col' => 4],
            ['name' => 'zip', 'label' => 'CEP', 'col' => 3],
            ['name' => 'address', 'label' => 'Endereço', 'col' => 6],
            ['name' => 'city', 'label' => 'Cidade', 'col' => 3],
            ['name' => 'state', 'label' => 'UF', 'col' => 2, 'maxlength' => 2],
            ['name' => 'notes', 'label' => 'Observações', 'type' => 'textarea', 'col' => 12],
        ];
    }

    protected function afterSave(int $id, array $data, ?array $record): void
    {
        flash('success', 'Fornecedor salvo com sucesso.');
        $this->redirect($this->route);
    }
}
