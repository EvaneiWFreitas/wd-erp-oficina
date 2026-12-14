<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Labels;
use App\Core\Validator;
use App\Models\Account;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Part;
use App\Models\Service;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use App\Services\WorkOrderService;

class WorkOrderController extends AdminController
{
    protected string $module = 'work_orders';

    public const CHECKLIST_ITEMS = [
        'estepe' => 'Estepe / pneu de reserva',
        'macaco' => 'Macaco',
        'chave_roda' => 'Chave de roda',
        'triangulo' => 'Triângulo',
        'extintor' => 'Extintor de incêndio',
        'documentos' => 'Documentos do veículo',
        'radio' => 'Rádio / multimídia',
        'tapetes' => 'Tapetes',
        'antena' => 'Antena',
        'luzes' => 'Faróis e lanternas',
        'vidros' => 'Vidros e retrovisores',
        'bancos' => 'Bancos e forrações',
        'painel' => 'Painel e instrumentos',
        'combustivel' => 'Nível de combustível',
    ];

    public function index(): void
    {
        $q = trim((string)$this->query('q', ''));
        $status = (string)$this->query('status', '');
        $result = WorkOrder::searchPaginated($this->page(), $this->perPage(), $q, $status);
        $this->view('work_orders/index', [
            'pageTitle' => 'Ordens de Serviço',
            'result' => $result,
            'q' => $q,
            'status' => $status,
            'statuses' => Labels::OS_STATUS,
        ]);
    }

    public function create(): void
    {
        $this->form(null);
    }

    public function edit(string $id): void
    {
        $os = $this->load($id);
        if (in_array($os['status'], ['cancelada'], true)) {
            flash('danger', 'OS cancelada não pode ser editada.');
            $this->redirect('admin/os/' . $id);
        }
        $this->form($os);
    }

    private function form(?array $os): void
    {
        $preClient = $os ? (int)$os['client_id'] : (int)$this->query('client_id', 0);
        $preVehicle = $os ? (int)$os['vehicle_id'] : (int)$this->query('vehicle_id', 0);
        $this->view('work_orders/form', [
            'pageTitle' => $os ? 'Editar OS ' . $os['number'] : 'Nova ordem de serviço',
            'os' => $os,
            'clients' => Client::options(),
            'vehicles' => Database::all('SELECT id, client_id, brand, model, plate FROM vehicles ORDER BY brand, model'),
            'mechanics' => Employee::mechanicOptions(),
            'preClient' => $preClient,
            'preVehicle' => $preVehicle,
        ]);
    }

    public function store(): void
    {
        $this->requirePost();
        $errors = Validator::validate($_POST, [
            'client_id' => 'required|integer',
            'vehicle_id' => 'required|integer',
        ]);
        if ($errors) {
            keep_old($_POST);
            flash('danger', implode('<br>', array_values($errors)));
            $this->redirect('admin/os/nova');
        }
        $clientId = (int)$this->post('client_id');
        $vehicleId = (int)$this->post('vehicle_id');
        $vehicle = Vehicle::find($vehicleId);
        if (!$vehicle || (int)$vehicle['client_id'] !== $clientId) {
            keep_old($_POST);
            flash('danger', 'O veículo selecionado não pertence ao cliente informado.');
            $this->redirect('admin/os/nova');
        }
        $id = WorkOrder::create([
            'number' => WorkOrder::nextNumber(),
            'client_id' => $clientId,
            'vehicle_id' => $vehicleId,
            'mechanic_id' => $this->post('mechanic_id') ? (int)$this->post('mechanic_id') : null,
            'status' => 'aguardando_avaliacao',
            'entry_at' => now_db(),
            'mileage_in' => $this->post('mileage_in') !== '' ? (int)$this->post('mileage_in') : null,
            'fuel_level' => $this->post('fuel_level') ?: null,
            'complaint' => trim((string)$this->post('complaint', '')),
            'diagnosis' => trim((string)$this->post('diagnosis', '')),
            'expected_delivery' => $this->post('expected_delivery') ?: null,
            'notes' => trim((string)$this->post('notes', '')),
            'created_by' => Auth::id(),
        ]);
        if ($this->post('mileage_in') !== '' && (int)$this->post('mileage_in') !== (int)($vehicle['mileage'] ?? 0)) {
            Database::update('vehicles', ['mileage' => (int)$this->post('mileage_in')], 'id = ?', [$vehicleId]);
        }
        Audit::log('criar', 'work_orders', $id, 'OS criada');
        flash('success', 'OS criada. Adicione serviços e peças.');
        $this->redirect('admin/os/' . $id);
    }

    public function update(string $id): void
    {
        $this->requirePost();
        $os = $this->load($id);
        $clientId = (int)$this->post('client_id');
        $vehicleId = (int)$this->post('vehicle_id');
        $vehicle = Vehicle::find($vehicleId);
        if (!$vehicle || (int)$vehicle['client_id'] !== $clientId) {
            flash('danger', 'O veículo selecionado não pertence ao cliente informado.');
            $this->redirect('admin/os/' . $id . '/editar');
        }
        WorkOrder::updateRow((int)$id, [
            'client_id' => $clientId,
            'vehicle_id' => $vehicleId,
            'mechanic_id' => $this->post('mechanic_id') ? (int)$this->post('mechanic_id') : null,
            'mileage_in' => $this->post('mileage_in') !== '' ? (int)$this->post('mileage_in') : null,
            'fuel_level' => $this->post('fuel_level') ?: null,
            'complaint' => trim((string)$this->post('complaint', '')),
            'diagnosis' => trim((string)$this->post('diagnosis', '')),
            'expected_delivery' => $this->post('expected_delivery') ?: null,
            'notes' => trim((string)$this->post('notes', '')),
        ]);
        Audit::log('editar', 'work_orders', (int)$id, 'OS atualizada');
        flash('success', 'OS atualizada.');
        $this->redirect('admin/os/' . $id);
    }

    public function show(string $id): void
    {
        $os = $this->load($id);
        $account = Database::first("SELECT * FROM accounts WHERE work_order_id = ? AND type = 'receber' ORDER BY id DESC LIMIT 1", [(int)$id]);
        $entry = json_decode((string)$os['checklist_entry'], true) ?: [];
        $exit = json_decode((string)$os['checklist_exit'], true) ?: [];
        $this->view('work_orders/show', [
            'pageTitle' => 'OS ' . $os['number'],
            'os' => $os,
            'items' => WorkOrder::items((int)$id),
            'photos' => WorkOrder::photos((int)$id),
            'parts' => Part::all('name ASC'),
            'services' => Service::all('name ASC'),
            'statuses' => Labels::OS_STATUS,
            'account' => $account,
            'checklistItems' => self::CHECKLIST_ITEMS,
            'checklistEntry' => $entry,
            'checklistExit' => $exit,
        ]);
    }

    public function updateStatus(string $id): void
    {
        $this->requirePost();
        $os = $this->load($id);
        $new = (string)$this->post('status', '');
        if (!isset(Labels::OS_STATUS[$new])) {
            flash('danger', 'Status inválido.');
            $this->redirect('admin/os/' . $id);
        }
        if (in_array($os['status'], ['entregue', 'cancelada'], true) && $new !== 'cancelada') {
            flash('danger', 'OS entregue ou cancelada não pode mudar de status.');
            $this->redirect('admin/os/' . $id);
        }
        if ($new === 'concluida' && !WorkOrder::items((int)$id)) {
            flash('danger', 'Adicione ao menos um serviço ou peça antes de concluir a OS.');
            $this->redirect('admin/os/' . $id);
        }
        try {
            Database::update('work_orders', ['status' => $new], 'id = ?', [(int)$id]);
            if ($new === 'concluida') {
                WorkOrderService::onCompleted((int)$id);
            } elseif ($new === 'cancelada') {
                WorkOrderService::onCancelled((int)$id);
            } elseif ($new === 'entregue') {
                Database::update('work_orders', ['delivered_at' => now_db()], 'id = ?', [(int)$id]);
            }
            Audit::log('status', 'work_orders', (int)$id, 'Status alterado de ' . $os['status'] . ' para ' . $new);
            flash('success', 'Status atualizado para "' . Labels::status($new) . '".');
            if ($new === 'concluida') {
                flash('info', 'Estoque baixado, conta a receber e comissões geradas automaticamente.');
            }
        } catch (\Throwable $e) {
            Database::update('work_orders', ['status' => $os['status']], 'id = ?', [(int)$id]);
            flash('danger', $e->getMessage());
        }
        $this->redirect('admin/os/' . $id);
    }

    public function addItem(string $id): void
    {
        $this->requirePost();
        $os = $this->load($id);
        if (in_array($os['status'], ['concluida', 'aguardando_retirada', 'entregue', 'cancelada'], true)) {
            flash('danger', 'Esta OS não permite mais alteração de itens.');
            $this->redirect('admin/os/' . $id);
        }
        $type = (string)$this->post('type', 'avulso');
        if (!in_array($type, ['servico', 'peca', 'avulso'], true)) $type = 'avulso';
        $qty = max(0.01, parse_money($this->post('qty', 1)));
        $refId = $this->post('ref_id') ? (int)$this->post('ref_id') : null;
        $description = trim((string)$this->post('description', ''));
        $unit = parse_money($this->post('unit_price', 0));

        if ($type === 'servico') {
            $ref = $refId ? Service::find($refId) : null;
            if (!$ref) {
                flash('danger', 'Selecione um serviço válido.');
                $this->redirect('admin/os/' . $id);
            }
            $description = $description ?: $ref['name'];
            $unit = $unit > 0 ? $unit : (float)$ref['price'];
        } elseif ($type === 'peca') {
            $ref = $refId ? Part::find($refId) : null;
            if (!$ref) {
                flash('danger', 'Selecione uma peça válida.');
                $this->redirect('admin/os/' . $id);
            }
            $description = $description ?: $ref['name'];
            $unit = $unit > 0 ? $unit : (float)$ref['price'];
        } elseif ($description === '') {
            flash('danger', 'Descreva o item avulso.');
            $this->redirect('admin/os/' . $id);
        }
        Database::insert('work_order_items', [
            'work_order_id' => (int)$id,
            'type' => $type,
            'ref_id' => $refId,
            'description' => mb_substr($description, 0, 200),
            'qty' => $qty,
            'unit_price' => $unit,
            'total' => round($qty * $unit, 2),
        ]);
        WorkOrderService::recalculate((int)$id);
        Audit::log('item', 'work_orders', (int)$id, 'Item adicionado: ' . $description);
        flash('success', 'Item adicionado à OS.');
        $this->redirect('admin/os/' . $id);
    }

    public function deleteItem(string $id, string $itemId): void
    {
        $this->requirePost();
        $os = $this->load($id);
        if ((int)$os['stock_applied']) {
            flash('danger', 'Estoque já movimentado por esta OS. Cancele a OS para estornar antes de remover itens.');
            $this->redirect('admin/os/' . $id);
        }
        Database::run('DELETE FROM work_order_items WHERE id = ? AND work_order_id = ?', [(int)$itemId, (int)$id]);
        WorkOrderService::recalculate((int)$id);
        Audit::log('item_excluir', 'work_orders', (int)$id, 'Item removido #' . $itemId);
        flash('success', 'Item removido.');
        $this->redirect('admin/os/' . $id);
    }

    public function adjustments(string $id): void
    {
        $this->requirePost();
        $this->load($id);
        Database::update('work_orders', [
            'discount' => max(0, parse_money($this->post('discount', 0))),
            'surcharge' => max(0, parse_money($this->post('surcharge', 0))),
        ], 'id = ?', [(int)$id]);
        WorkOrderService::recalculate((int)$id);
        Audit::log('ajuste', 'work_orders', (int)$id, 'Desconto/acréscimo atualizado');
        flash('success', 'Valores atualizados.');
        $this->redirect('admin/os/' . $id);
    }

    public function uploadPhoto(string $id): void
    {
        $this->requirePost();
        $this->load($id);
        $phase = (string)$this->post('phase', 'entrada');
        if (!in_array($phase, ['entrada', 'saida'], true)) $phase = 'entrada';
        try {
            $path = upload_file($_FILES['photo'] ?? [], 'os/' . (int)$id);
            if (!$path) throw new \RuntimeException('Selecione uma imagem.');
            Database::insert('work_order_photos', [
                'work_order_id' => (int)$id,
                'phase' => $phase,
                'file_path' => $path,
            ]);
            Audit::log('foto', 'work_orders', (int)$id, 'Foto adicionada (' . $phase . ')');
            flash('success', 'Foto adicionada.');
        } catch (\Throwable $e) {
            flash('danger', $e->getMessage());
        }
        $this->redirect('admin/os/' . $id);
    }

    public function deletePhoto(string $id, string $photoId): void
    {
        $this->requirePost();
        $this->load($id);
        $photo = Database::first('SELECT * FROM work_order_photos WHERE id = ? AND work_order_id = ?', [(int)$photoId, (int)$id]);
        if ($photo) {
            $file = ROOT_PATH . '/uploads/' . $photo['file_path'];
            if (is_file($file)) @unlink($file);
            Database::run('DELETE FROM work_order_photos WHERE id = ?', [(int)$photoId]);
            flash('success', 'Foto removida.');
        }
        $this->redirect('admin/os/' . $id);
    }

    public function saveSignatures(string $id): void
    {
        $this->requirePost();
        $this->load($id);
        $data = [];
        foreach (['signature_customer', 'signature_tech'] as $field) {
            $value = (string)$this->post($field, '');
            if ($value !== '' && str_starts_with($value, 'data:image/png;base64,')) {
                if (strlen($value) > 2_000_000) {
                    flash('danger', 'Assinatura muito grande, tente novamente.');
                    $this->redirect('admin/os/' . $id);
                }
                $data[$field] = $value;
            }
        }
        if ($data) {
            Database::update('work_orders', $data, 'id = ?', [(int)$id]);
            Audit::log('assinatura', 'work_orders', (int)$id, 'Assinaturas atualizadas');
            flash('success', 'Assinaturas salvas.');
        }
        $this->redirect('admin/os/' . $id);
    }

    public function saveChecklist(string $id): void
    {
        $this->requirePost();
        $this->load($id);
        $entry = [];
        $exit = [];
        foreach (self::CHECKLIST_ITEMS as $key => $label) {
            $e = (string)$this->post('entry_' . $key, 'na');
            $x = (string)$this->post('exit_' . $key, 'na');
            $entry[$key] = in_array($e, ['ok', 'avariado'], true) ? $e : 'na';
            $exit[$key] = in_array($x, ['ok', 'avariado'], true) ? $x : 'na';
        }
        Database::update('work_orders', [
            'checklist_entry' => json_encode($entry, JSON_UNESCAPED_UNICODE),
            'checklist_exit' => json_encode($exit, JSON_UNESCAPED_UNICODE),
            'fuel_level' => $this->post('fuel_level') ?: null,
        ], 'id = ?', [(int)$id]);
        Audit::log('checklist', 'work_orders', (int)$id, 'Checklist de entrada/saída salvo');
        flash('success', 'Checklist salvo.');
        $this->redirect('admin/os/' . $id);
    }

    public function printView(string $id): void
    {
        $os = $this->load($id);
        $this->view('work_orders/print', [
            'pageTitle' => 'OS ' . $os['number'],
            'os' => $os,
            'items' => WorkOrder::items((int)$id),
            'account' => Database::first("SELECT * FROM accounts WHERE work_order_id = ? AND type = 'receber' ORDER BY id DESC LIMIT 1", [(int)$id]),
        ], null);
    }

    public function destroy(string $id): void
    {
        $this->requirePost();
        $os = $this->load($id);
        $photos = WorkOrder::photos((int)$id);
        try {
            WorkOrderService::purge((int)$id);
        } catch (\Throwable $e) {
            flash('danger', 'Não foi possível excluir a OS: ' . $e->getMessage());
            $this->redirect('admin/os/' . $id);
        }
        foreach ($photos as $p) {
            $file = ROOT_PATH . '/uploads/' . $p['file_path'];
            if (is_file($file)) @unlink($file);
        }
        Audit::log('excluir', 'work_orders', (int)$id, 'OS excluída: ' . $os['number']);
        flash('success', 'OS ' . $os['number'] . ' excluída. Estoque estornado e lançamentos vinculados removidos.');
        $this->redirect('admin/os');
    }

    private function load(string $id): array
    {
        $os = WorkOrder::detail((int)$id);
        if (!$os) {
            flash('danger', 'Ordem de serviço não encontrada.');
            $this->redirect('admin/os');
        }
        return $os;
    }
}
