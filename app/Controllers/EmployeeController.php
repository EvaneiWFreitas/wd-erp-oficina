<?php
namespace App\Controllers;

use App\Core\Database;
use App\Models\Employee;

class EmployeeController extends CrudController
{
    protected string $module = 'employees';
    protected string $title = 'Funcionários';
    protected string $route = 'admin/funcionarios';
    protected string $modelClass = Employee::class;
    protected string $singular = 'funcionário';
    protected array $rules = [
        'name' => 'required|max:150',
        'email' => 'email',
        'hire_date' => 'date',
    ];

    protected function columns(): array
    {
        return [
            ['label' => 'Funcionário', 'render' => fn($r) => '<div class="d-flex align-items-center gap-2">'
                . ($r['photo_path']
                    ? '<img src="' . e(medias($r['photo_path'])) . '" alt="Foto" class="rounded-circle border" style="width:36px;height:36px;object-fit:cover">'
                    : '<span class="avatar" style="width:36px;height:36px;font-size:.7rem">' . e(initials($r['name'])) . '</span>')
                . '<div><div class="fw-semibold">' . e($r['name']) . '</div><div class="small text-secondary">' . e($r['position'] ?: '—') . '</div></div></div>'],
            ['label' => 'Contato', 'render' => fn($r) => e($r['phone'] ?: '—') . ($r['email'] ? '<div class="small text-secondary">' . e($r['email']) . '</div>' : '')],
            ['label' => 'Especialidade', 'render' => fn($r) => e($r['specialty'] ?: '—')],
            ['label' => 'Mecânico', 'render' => fn($r) => $r['is_mechanic'] ? '<span class="badge text-bg-primary">Sim</span>' : '<span class="badge text-bg-secondary">Não</span>'],
            ['label' => 'Comissão', 'render' => fn($r) => number_format((float)$r['commission_pct'], 2, ',', '.') . '%'],
            ['label' => 'Situação', 'render' => fn($r) => status_badge($r['status'])],
        ];
    }

    protected function fields(): array
    {
        $specialties = [
            'Mecânica automotiva' => 'Mecânica automotiva',
            'Mecânica de motocicletas' => 'Mecânica de motocicletas',
            'Elétrica automotiva' => 'Elétrica automotiva',
            'Injeção eletrônica' => 'Injeção eletrônica',
            'Suspensão' => 'Suspensão',
            'Freios' => 'Freios',
            'Motor' => 'Motor',
            'Funilaria e pintura' => 'Funilaria e pintura',
            'Atendimento' => 'Atendimento',
            'Administrativo' => 'Administrativo',
        ];
        $users = ['' => 'Sem usuário vinculado'];
        foreach (Database::all('SELECT id, name FROM users ORDER BY name') as $u) $users[$u['id']] = $u['name'];

        return [
            ['name' => 'name', 'label' => 'Nome completo', 'required' => true, 'col' => 6],
            ['name' => 'photo_path', 'label' => 'Foto do funcionário', 'type' => 'file', 'col' => 6, 'help' => 'PNG, JPG ou WEBP, até 8MB.'],
            ['name' => 'cpf', 'label' => 'CPF', 'col' => 3],
            ['name' => 'hire_date', 'label' => 'Data de admissão', 'type' => 'date', 'col' => 3],
            ['name' => 'phone', 'label' => 'Telefone', 'col' => 4],
            ['name' => 'email', 'label' => 'E-mail', 'type' => 'email', 'col' => 4],
            ['name' => 'position', 'label' => 'Cargo', 'col' => 4],
            ['name' => 'address', 'label' => 'Endereço', 'col' => 10],
            ['name' => 'specialty', 'label' => 'Especialidade', 'type' => 'select', 'options' => $specialties, 'col' => 5],
            ['name' => 'status', 'label' => 'Situação', 'type' => 'select', 'options' => ['ativo' => 'Ativo', 'inativo' => 'Inativo', 'ferias' => 'Férias', 'afastado' => 'Afastado'], 'col' => 3],
            ['name' => 'commission_pct', 'label' => 'Comissão (%)', 'type' => 'number', 'step' => '0.01', 'col' => 4],
            ['name' => 'is_mechanic', 'label' => 'Mecânico', 'type' => 'checkbox', 'help' => 'Este funcionário executa OS e recebe comissões', 'col' => 6],
            ['name' => 'user_id', 'label' => 'Usuário de acesso vinculado', 'type' => 'select', 'options' => $users, 'col' => 6],
            ['name' => 'notes', 'label' => 'Observações', 'type' => 'textarea', 'col' => 12],
        ];
    }

    protected function beforeSave(array $data, ?array $record): array
    {
        if (($data['hire_date'] ?? '') === '') $data['hire_date'] = null;
        if (($data['user_id'] ?? '') === '') $data['user_id'] = null;
        if (($data['commission_pct'] ?? '') === '') $data['commission_pct'] = 0;
        $data['photo_path'] = $this->applyPhoto($record['photo_path'] ?? null);
        return $data;
    }

    private function applyPhoto(?string $old): ?string
    {
        if (!empty($_FILES['photo_path']['name'])) {
            try {
                $path = upload_file($_FILES['photo_path'], 'employees');
                if ($path) {
                    $this->deletePhotoFile($old);
                    return $path;
                }
            } catch (\Throwable $e) {
                flash('warning', 'Dados salvos, mas a foto não pôde ser enviada: ' . $e->getMessage());
            }
            return $old;
        }
        if ($this->post('photo_path_remove')) {
            $this->deletePhotoFile($old);
            return null;
        }
        return $old;
    }

    private function deletePhotoFile(?string $path): void
    {
        if (!$path) return;
        $file = ROOT_PATH . '/uploads/' . $path;
        if (is_file($file)) @unlink($file);
    }

    protected function syncCommissions(int $mechanicId, float $pct): void
    {
        Database::run(
            'UPDATE commissions SET pct = ?, amount = ROUND(base_amount * ? / 100, 2) WHERE mechanic_id = ?',
            [$pct, $pct, $mechanicId]
        );
    }

    protected function afterSave(int $id, array $data, ?array $record): void
    {
        $pct = (float)($data['commission_pct'] ?? 0);
        $this->syncCommissions($id, $pct);
        flash('success', 'Funcionário salvo com sucesso.' . ($pct > 0 ? ' Comissões atualizadas para ' . number_format($pct, 2, ',', '.') . '%.' : ''));
        $this->redirect($this->route);
    }

    public function destroy(string $id): void
    {
        $employee = Employee::find((int)$id);
        if ($employee) $this->deletePhotoFile($employee['photo_path'] ?? null);
        parent::destroy($id);
    }
}
