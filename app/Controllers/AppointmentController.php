<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Labels;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Vehicle;
use App\Models\WorkOrder;

class AppointmentController extends AdminController
{
    protected string $module = 'appointments';

    public function index(): void
    {
        $q = trim((string)$this->query('q', ''));
        $status = (string)$this->query('status', '');
        $date = (string)$this->query('date', '');
        $where = [];
        $params = [];
        if ($status !== '' && isset(Labels::APPOINTMENT_STATUS[$status])) {
            $where[] = 'status = ?';
            $params[] = $status;
        }
        if ($date !== '') {
            $where[] = 'desired_date = ?';
            $params[] = $date;
        }
        $result = Appointment::paginate($this->page(), $this->perPage(), $q, $where, $params);
        $this->view('appointments/index', [
            'pageTitle' => 'Agendamentos',
            'result' => $result,
            'q' => $q,
            'status' => $status,
            'date' => $date,
            'statuses' => Labels::APPOINTMENT_STATUS,
            'pending' => Appointment::pendingCount(),
            'upcoming' => Appointment::upcoming(7),
        ]);
    }

    public function show(string $id): void
    {
        $appointment = Appointment::find((int)$id);
        if (!$appointment) {
            flash('danger', 'Agendamento não encontrado.');
            $this->redirect('admin/agendamentos');
        }
        $this->view('appointments/show', [
            'pageTitle' => 'Agendamento #' . $appointment['id'],
            'appointment' => $appointment,
            'statuses' => Labels::APPOINTMENT_STATUS,
        ]);
    }

    public function destroy(string $id): void
    {
        $this->requirePost();
        $appointment = Appointment::find((int)$id);
        if (!$appointment) {
            flash('danger', 'Agendamento não encontrado.');
            $this->redirect('admin/agendamentos');
        }
        Appointment::deleteRow((int)$id);
        Audit::log('excluir', 'appointments', (int)$id, 'Agendamento excluído: ' . $appointment['name'] . ' (' . $appointment['desired_date'] . ')');
        flash('success', 'Agendamento excluído.');
        $this->redirect('admin/agendamentos');
    }

    public function updateStatus(string $id): void
    {
        $this->requirePost();
        $appointment = Appointment::find((int)$id);
        if (!$appointment) {
            flash('danger', 'Agendamento não encontrado.');
            $this->redirect('admin/agendamentos');
        }
        $status = (string)$this->post('status', '');
        if (!isset(Labels::APPOINTMENT_STATUS[$status])) {
            flash('danger', 'Status inválido.');
            $this->redirect('admin/agendamentos');
        }
        Appointment::updateRow((int)$id, [
            'status' => $status,
            'admin_notes' => trim((string)$this->post('admin_notes', $appointment['admin_notes'])),
        ]);
        Audit::log('status', 'appointments', (int)$id, 'Agendamento ' . $appointment['status'] . ' → ' . $status);
        flash('success', 'Agendamento atualizado para "' . Labels::status($status) . '".');
        $this->redirect('admin/agendamentos');
    }

    public function convert(string $id): void
    {
        $this->requirePost();
        $appointment = Appointment::find((int)$id);
        if (!$appointment) {
            flash('danger', 'Agendamento não encontrado.');
            $this->redirect('admin/agendamentos');
        }
        if ($appointment['status'] === 'concluido') {
            flash('danger', 'Este agendamento já foi concluído.');
            $this->redirect('admin/agendamentos');
        }
        $phone = preg_replace('/\D/', '', (string)($appointment['whatsapp'] ?: $appointment['phone']));
        $client = null;
        if (strlen($phone) >= 8) {
            $tail = substr($phone, -9);
            foreach (Database::all('SELECT * FROM clients WHERE phone IS NOT NULL OR whatsapp IS NOT NULL') as $row) {
                $candidate = preg_replace('/\D/', '', (string)($row['whatsapp'] ?: $row['phone']));
                if ($candidate !== '' && str_ends_with($candidate, $tail)) {
                    $client = $row;
                    break;
                }
            }
        }
        $clientId = (int)$this->post('client_id');
        if ($clientId) $client = Client::find($clientId);
        if (!$client) {
            $clientId = Client::create([
                'code' => Client::nextCode(),
                'name' => $appointment['name'],
                'person_type' => 'PF',
                'phone' => $appointment['phone'],
                'whatsapp' => $appointment['whatsapp'],
                'email' => $appointment['email'],
                'notes' => 'Cliente criado a partir do agendamento #' . $appointment['id'],
            ]);
            $client = Client::find($clientId);
        } else {
            $clientId = (int)$client['id'];
        }
        $vehicleId = (int)$this->post('vehicle_id');
        $vehicle = $vehicleId ? Vehicle::find($vehicleId) : null;
        if (!$vehicle) {
            $vehicle = Database::first(
                'SELECT * FROM vehicles WHERE client_id = ? AND brand = ? AND model = ? LIMIT 1',
                [$clientId, $appointment['brand'], $appointment['model']]
            );
        }
        if (!$vehicle) {
            $vehicleId = Vehicle::create([
                'client_id' => $clientId,
                'category' => $appointment['vehicle_type'] === 'motocicleta' ? 'motocicleta' : 'automovel',
                'brand' => $appointment['brand'] ?: 'Não informado',
                'model' => $appointment['model'] ?: 'Não informado',
                'notes' => 'Veículo criado a partir do agendamento #' . $appointment['id'],
            ]);
        } else {
            $vehicleId = (int)$vehicle['id'];
        }
        $complaint = trim(($appointment['service'] ?: 'Serviço agendado') . ($appointment['description'] ? ' — ' . $appointment['description'] : ''));
        $osId = WorkOrder::create([
            'number' => WorkOrder::nextNumber(),
            'client_id' => $clientId,
            'vehicle_id' => $vehicleId,
            'mechanic_id' => $this->post('mechanic_id') ? (int)$this->post('mechanic_id') : null,
            'status' => 'aguardando_avaliacao',
            'entry_at' => now_db(),
            'complaint' => $complaint,
            'created_by' => Auth::id(),
        ]);
        Appointment::updateRow((int)$id, [
            'status' => 'concluido',
            'admin_notes' => trim((string)($appointment['admin_notes'] . "\nOS gerada: #" . $osId)),
        ]);
        Audit::log('converter', 'appointments', (int)$id, 'Agendamento convertido na OS #' . $osId);
        flash('success', 'Agendamento convertido em OS com sucesso.');
        $this->redirect('admin/os/' . $osId);
    }
}
