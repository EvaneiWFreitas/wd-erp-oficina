<?php
namespace App\Controllers;

use App\Models\Service;

class ServiceController extends CrudController
{
    protected string $module = 'services';
    protected string $title = 'Catálogo de Serviços';
    protected string $route = 'admin/servicos';
    protected string $modelClass = Service::class;
    protected string $singular = 'serviço';
    protected array $rules = [
        'name' => 'required|max:150',
        'price' => 'required',
        'duration_min' => 'required|integer',
    ];

    protected function columns(): array
    {
        return [
            ['label' => 'Serviço', 'render' => fn($r) => '<div class="fw-semibold">' . e($r['name']) . '</div><div class="small text-secondary">' . e($r['category']) . '</div>'],
            ['label' => 'Descrição', 'render' => fn($r) => '<span class="small text-secondary">' . e(mb_strimwidth($r['description'] ?: '—', 0, 80, '…')) . '</span>'],
            ['label' => 'Preço', 'render' => fn($r) => money($r['price'])],
            ['label' => 'Duração', 'render' => fn($r) => (int)$r['duration_min'] . ' min'],
            ['label' => 'Situação', 'render' => fn($r) => $r['active'] ? '<span class="badge text-bg-success">Ativo</span>' : '<span class="badge text-bg-secondary">Inativo</span>'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nome do serviço', 'required' => true, 'col' => 8],
            ['name' => 'category', 'label' => 'Categoria', 'col' => 4, 'default' => 'Geral'],
            ['name' => 'price', 'label' => 'Preço (R$)', 'type' => 'money', 'required' => true, 'col' => 4],
            ['name' => 'duration_min', 'label' => 'Duração estimada (min)', 'type' => 'number', 'required' => true, 'col' => 4, 'default' => 60],
            ['name' => 'active', 'label' => 'Ativo', 'type' => 'checkbox', 'default' => 1, 'col' => 4],
            ['name' => 'description', 'label' => 'Descrição', 'type' => 'textarea', 'col' => 12],
        ];
    }

    protected function afterSave(int $id, array $data, ?array $record): void
    {
        flash('success', 'Serviço salvo com sucesso.');
        $this->redirect($this->route);
    }
}
