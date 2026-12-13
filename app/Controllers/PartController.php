<?php
namespace App\Controllers;

use App\Core\Audit;
use App\Models\Part;
use App\Models\Supplier;

class PartController extends CrudController
{
    protected string $module = 'inventory';
    protected string $title = 'Estoque de Peças';
    protected string $route = 'admin/estoque';
    protected string $modelClass = Part::class;
    protected string $singular = 'peça';
    protected string $viewPrefix = 'crud';
    protected array $rules = [
        'name' => 'required|max:150',
        'price' => 'required',
        'cost' => 'required',
    ];
    private bool $isNew = false;

    protected function search(string $q): array
    {
        $where = [];
        if ((string)$this->query('low', '') === '1') {
            $where = ['active = 1', 'stock_qty <= min_stock'];
        }
        return Part::paginate($this->page(), $this->perPage(), $q, $where);
    }

    protected function filters(): array
    {
        return [
            ['name' => 'low', 'label' => 'Somente estoque baixo', 'options' => ['1' => 'Estoque baixo']],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Peça', 'render' => fn($r) => '<a class="fw-semibold" href="' . e(url($this->route . '/' . $r['id'])) . '">' . e($r['name']) . '</a><div class="small text-secondary font-monospace">' . e($r['code']) . '</div>'],
            ['label' => 'Categoria/Marca', 'render' => fn($r) => e($r['category'] ?: '—') . '<div class="small text-secondary">' . e($r['brand'] ?: '') . '</div>'],
            ['label' => 'Custo', 'render' => fn($r) => money($r['cost'])],
            ['label' => 'Venda', 'render' => fn($r) => '<span class="fw-semibold">' . money($r['price']) . '</span>'],
            ['label' => 'Estoque', 'render' => function ($r) {
                $low = (float)$r['stock_qty'] <= (float)$r['min_stock'];
                return '<span class="badge text-bg-' . ($low ? 'danger' : 'success') . '">' . number_format((float)$r['stock_qty'], 0, ',', '.') . '</span><div class="small text-secondary">mín. ' . number_format((float)$r['min_stock'], 0, ',', '.') . '</div>';
            }],
            ['label' => 'Local', 'render' => fn($r) => e($r['location'] ?: '—')],
        ];
    }

    protected function fields(): array
    {
        $fields = [
            ['name' => 'code', 'label' => 'Código interno', 'col' => 3, 'help' => 'Deixe vazio para gerar automaticamente'],
            ['name' => 'barcode', 'label' => 'Código de barras', 'col' => 3],
            ['name' => 'name', 'label' => 'Descrição da peça', 'required' => true, 'col' => 6],
            ['name' => 'category', 'label' => 'Categoria', 'col' => 4],
            ['name' => 'brand', 'label' => 'Marca', 'col' => 4],
            ['name' => 'manufacturer', 'label' => 'Fabricante', 'col' => 4],
            ['name' => 'supplier_id', 'label' => 'Fornecedor', 'type' => 'select', 'options' => fn() => Supplier::options(), 'col' => 6],
            ['name' => 'location', 'label' => 'Localização no estoque', 'col' => 6],
            ['name' => 'cost', 'label' => 'Custo de aquisição (R$)', 'type' => 'money', 'required' => true, 'col' => 3],
            ['name' => 'price', 'label' => 'Preço de venda (R$)', 'type' => 'money', 'required' => true, 'col' => 3],
            ['name' => 'min_stock', 'label' => 'Estoque mínimo', 'type' => 'number', 'step' => '0.01', 'col' => 3, 'default' => 1],
            ['name' => 'active', 'label' => 'Ativo', 'type' => 'checkbox', 'default' => 1, 'col' => 3],
        ];
        if ($this->isNew) {
            $fields[] = ['name' => 'initial_stock', 'label' => 'Estoque inicial', 'type' => 'number', 'step' => '0.01', 'col' => 3, 'default' => 0, 'help' => 'Gera movimentação de entrada'];
        }
        return $fields;
    }

    public function create(): void
    {
        $this->isNew = true;
        parent::create();
    }

    public function edit(string $id): void
    {
        $this->isNew = false;
        parent::edit($id);
    }

    protected function beforeSave(array $data, ?array $record): array
    {
        if (($data['code'] ?? '') === '') $data['code'] = Part::nextCode();
        if (($data['supplier_id'] ?? '') === '') $data['supplier_id'] = null;
        if (($data['min_stock'] ?? '') === '') $data['min_stock'] = 0;
        return $data;
    }

    protected function afterSave(int $id, array $data, ?array $record): void
    {
        if (!$record) {
            $initial = (float)str_replace(',', '.', (string)$this->post('initial_stock', '0'));
            if ($initial > 0) {
                Part::adjustStock($id, $initial, 'entrada', (float)($data['cost'] ?? 0), 'Estoque inicial', null, null, \App\Core\Auth::id());
            }
            flash('success', 'Peça cadastrada com sucesso.');
        } else {
            flash('success', 'Peça atualizada com sucesso.');
        }
        $this->redirect($this->route . '/' . $id);
    }

    public function show(string $id): void
    {
        $part = Part::find((int)$id);
        if (!$part) {
            flash('danger', 'Peça não encontrada.');
            $this->redirect($this->route);
        }
        $this->view('inventory/show', [
            'pageTitle' => 'Peça',
            'part' => $part,
            'movements' => Part::movements((int)$id, 100),
        ]);
    }

    public function move(string $id): void
    {
        $this->requirePost();
        $part = Part::find((int)$id);
        if (!$part) {
            flash('danger', 'Peça não encontrada.');
            $this->redirect($this->route);
        }
        $type = (string)$this->post('type', 'entrada');
        if (!in_array($type, ['entrada', 'saida', 'ajuste'], true)) {
            flash('danger', 'Tipo de movimentação inválido.');
            $this->redirect($this->route . '/' . $id);
        }
        $qty = parse_money($this->post('qty', 0));
        if ($type !== 'ajuste' && $qty <= 0) {
            flash('danger', 'Informe uma quantidade válida.');
            $this->redirect($this->route . '/' . $id);
        }
        try {
            $cost = (float)$part['cost'];
            if ($type === 'entrada' && $this->post('unit_cost') !== null && $this->post('unit_cost') !== '') {
                $cost = parse_money($this->post('unit_cost'));
            }
            Part::adjustStock((int)$id, $qty, $type, $cost, (string)$this->post('reason', 'Movimentação manual'), null, null, \App\Core\Auth::id());
            Audit::log('movimentacao_estoque', 'inventory', (int)$id, $type . ' ' . $qty . ' un. — ' . $this->post('reason', ''));
            flash('success', 'Movimentação registrada. Novo saldo: ' . number_format((float)Part::find((int)$id)['stock_qty'], 0, ',', '.'));
        } catch (\Throwable $e) {
            flash('danger', $e->getMessage());
        }
        $this->redirect($this->route . '/' . $id);
    }
}
