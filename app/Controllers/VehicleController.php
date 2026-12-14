<?php
namespace App\Controllers;

use App\Models\Client;
use App\Models\Vehicle;
use App\Core\Audit;
use App\Core\Database;

class VehicleController extends CrudController
{
    protected string $module = 'vehicles';
    protected string $title = 'Veículos e Motocicletas';
    protected string $route = 'admin/veiculos';
    protected string $modelClass = Vehicle::class;
    protected string $singular = 'veículo';
    protected string $viewPrefix = 'crud';
    protected array $rules = [
        'client_id' => 'required|integer',
        'category' => 'required|in:automovel,motocicleta',
        'brand' => 'required|max:80',
        'model' => 'required|max:120',
    ];

    protected function search(string $q): array
    {
        return Vehicle::searchPaginated($this->page(), $this->perPage(), $q, (string)$this->query('category', ''), (int)$this->query('client_id', 0) ?: null);
    }

    protected function filters(): array
    {
        return [
            ['name' => 'category', 'label' => 'Categoria', 'options' => ['automovel' => 'Automóveis', 'motocicleta' => 'Motocicletas']],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Veículo', 'render' => fn($r) => '<a class="fw-semibold" href="' . e(url($this->route . '/' . $r['id'])) . '">' . e($r['brand'] . ' ' . $r['model']) . '</a><div class="small text-secondary">' . e($r['color'] ?: '') . ($r['year_model'] ? ' · ' . (int)$r['year_model'] : '') . '</div>'],
            ['label' => 'Categoria', 'render' => fn($r) => $r['category'] === 'motocicleta' ? '<span class="badge text-bg-info">Moto</span>' : '<span class="badge text-bg-primary">Carro</span>'],
            ['label' => 'Placa', 'render' => fn($r) => '<span class="font-monospace">' . e($r['plate'] ?: '—') . '</span>'],
            ['label' => 'Proprietário', 'render' => fn($r) => '<a href="' . e(url('admin/clientes/' . $r['client_id'])) . '">' . e($r['client_name']) . '</a><div class="small text-secondary">' . e($r['client_code']) . '</div>'],
            ['label' => 'KM', 'render' => fn($r) => $r['mileage'] !== null ? number_format((int)$r['mileage'], 0, ',', '.') : '—'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'client_id', 'label' => 'Proprietário (cliente)', 'type' => 'select', 'options' => fn() => Client::options(), 'required' => true, 'col' => 6],
            ['name' => 'category', 'label' => 'Categoria', 'type' => 'select', 'options' => ['automovel' => 'Automóvel', 'motocicleta' => 'Motocicleta'], 'required' => true, 'col' => 3],
            ['name' => 'plate', 'label' => 'Placa', 'col' => 3, 'maxlength' => 10],
            ['name' => 'brand', 'label' => 'Marca', 'required' => true, 'col' => 4],
            ['name' => 'model', 'label' => 'Modelo', 'required' => true, 'col' => 4],
            ['name' => 'color', 'label' => 'Cor', 'col' => 4],
            ['name' => 'year_manuf', 'label' => 'Ano fabricação', 'type' => 'number', 'col' => 3],
            ['name' => 'year_model', 'label' => 'Ano modelo', 'type' => 'number', 'col' => 3],
            ['name' => 'mileage', 'label' => 'Quilometragem atual', 'type' => 'number', 'col' => 3],
            ['name' => 'fuel', 'label' => 'Combustível', 'type' => 'select', 'options' => ['Gasolina' => 'Gasolina', 'Etanol' => 'Etanol', 'Flex' => 'Flex', 'Diesel' => 'Diesel', 'GNV' => 'GNV', 'Elétrico' => 'Elétrico', 'Híbrido' => 'Híbrido'], 'col' => 3],
            ['name' => 'renavam', 'label' => 'RENAVAM', 'col' => 4],
            ['name' => 'chassis', 'label' => 'Chassi', 'col' => 4],
            ['name' => 'engine_number', 'label' => 'Número do motor', 'col' => 4],
            ['name' => 'doors', 'label' => 'Portas (carros)', 'type' => 'number', 'col' => 3],
            ['name' => 'transmission', 'label' => 'Câmbio / transmissão', 'type' => 'select', 'options' => ['Manual' => 'Manual', 'Automático' => 'Automático', 'Automatizado' => 'Automatizado', 'CVT' => 'CVT'], 'col' => 3],
            ['name' => 'engine_size', 'label' => 'Motorização / cilindrada', 'col' => 3, 'help' => 'Ex.: 1.0, 2.0 ou 160cc'],
            ['name' => 'active', 'label' => 'Ativo', 'type' => 'checkbox', 'default' => 1, 'col' => 3],
            ['name' => 'notes', 'label' => 'Informações adicionais', 'type' => 'textarea', 'col' => 12],
        ];
    }

    protected function beforeSave(array $data, ?array $record): array
    {
        foreach (['year_manuf', 'year_model', 'mileage', 'doors', 'client_id'] as $n) {
            if (($data[$n] ?? '') === '') $data[$n] = null;
        }
        return $data;
    }

    protected function afterSave(int $id, array $data, ?array $record): void
    {
        $this->redirect($this->route . '/' . $id);
    }

    protected function form(?array $record): void
    {
        $this->view('vehicles/form', [
            'pageTitle' => ($record ? 'Editar ' : 'Novo ') . strtolower($this->singular),
            'title' => ($record ? 'Editar ' : 'Novo ') . strtolower($this->singular),
            'route' => $this->route,
            'fields' => $this->resolveFields(),
            'record' => $record,
            'singular' => $this->singular,
            'photos' => $record ? Vehicle::photos((int)$record['id']) : [],
            'photoRoute' => $this->route,
        ]);
    }

    public function show(string $id): void
    {
        $vehicle = Vehicle::find((int)$id);
        if (!$vehicle) {
            flash('danger', 'Veículo não encontrado.');
            $this->redirect($this->route);
        }
        $client = Client::find((int)$vehicle['client_id']);
        $history = Vehicle::maintenanceHistory((int)$id);
        $this->view('vehicles/show', [
            'pageTitle' => 'Veículo',
            'vehicle' => $vehicle,
            'client' => $client,
            'history' => $history,
            'photos' => Vehicle::photos((int)$id),
        ]);
    }

    public function uploadPhoto(string $id): void
    {
        $this->requirePost();
        $vehicle = Vehicle::find((int)$id);
        if (!$vehicle) {
            flash('danger', 'Veículo não encontrado.');
            $this->redirect($this->route);
        }
        try {
            $path = upload_file($_FILES['photo'] ?? [], 'vehicles/' . (int)$id);
            if (!$path) throw new \RuntimeException('Selecione uma imagem.');
            Vehicle::addPhoto((int)$id, $path);
            Audit::log('foto', $this->module, (int)$id, 'Foto adicionada ao veículo');
            flash('success', 'Foto adicionada.');
        } catch (\Throwable $e) {
            flash('danger', $e->getMessage());
        }
        $this->redirect($this->route . '/' . $id);
    }

    public function deletePhoto(string $id, string $photoId): void
    {
        $this->requirePost();
        $photo = Database::first('SELECT * FROM vehicle_photos WHERE id = ? AND vehicle_id = ?', [(int)$photoId, (int)$id]);
        if ($photo) {
            $file = ROOT_PATH . '/uploads/' . $photo['file_path'];
            if (is_file($file)) @unlink($file);
            Vehicle::deletePhoto((int)$photoId, (int)$id);
            Audit::log('foto', $this->module, (int)$id, 'Foto removida do veículo');
            flash('success', 'Foto removida.');
        }
        $this->redirect($this->route . '/' . $id);
    }
}
