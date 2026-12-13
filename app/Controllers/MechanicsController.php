<?php
namespace App\Controllers;

use App\Models\Employee;

class MechanicsController extends EmployeeController
{
    protected string $module = 'employees_mechanics';
    protected string $title = 'Mecânicos';
    protected string $route = 'admin/mecanicos';
    protected string $singular = 'mecânico';

    protected function search(string $q): array
    {
        return Employee::paginate($this->page(), $this->perPage(), $q, ['is_mechanic = 1']);
    }

    protected function beforeSave(array $data, ?array $record): array
    {
        $data = parent::beforeSave($data, $record);
        $data['is_mechanic'] = 1;
        $data['status'] = $data['status'] ?: 'ativo';
        return $data;
    }

    protected function afterSave(int $id, array $data, ?array $record): void
    {
        flash('success', 'Mecânico salvo com sucesso.');
        $this->redirect($this->route);
    }
}
