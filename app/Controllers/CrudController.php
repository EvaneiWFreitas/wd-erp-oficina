<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Auth;
use App\Core\Audit;
use App\Core\Database;
use App\Core\View;

abstract class CrudController extends AdminController
{
    protected string $title = 'Registros';
    protected string $route = '';
    protected string $modelClass = '';
    protected string $singular = 'registro';
    protected array $rules = [];
    protected string $viewPrefix = 'crud';

    abstract protected function columns(): array;
    abstract protected function fields(): array;

    public function index(): void
    {
        $q = trim((string)$this->query('q', ''));
        $result = $this->search($q);
        $this->view($this->viewPrefix . '/index', [
            'pageTitle' => $this->title,
            'title' => $this->title,
            'route' => $this->route,
            'columns' => $this->columns(),
            'result' => $result,
            'q' => $q,
            'singular' => $this->singular,
            'filters' => $this->filters(),
        ]);
    }

    protected function filters(): array
    {
        return [];
    }

    protected function search(string $q): array
    {
        $model = $this->modelClass;
        return $model::paginate($this->page(), $this->perPage(), $q);
    }

    public function create(): void
    {
        $this->form(null);
    }

    public function edit(string $id): void
    {
        $model = $this->modelClass;
        $record = $model::find((int)$id);
        if (!$record) {
            flash('danger', ucfirst($this->singular) . ' não encontrado.');
            $this->redirect($this->route);
        }
        $this->form($record);
    }

    protected function form(?array $record): void
    {
        $this->view($this->viewPrefix . '/form', [
            'pageTitle' => ($record ? 'Editar ' : 'Novo ') . strtolower($this->singular),
            'title' => ($record ? 'Editar ' : 'Novo ') . strtolower($this->singular),
            'route' => $this->route,
            'fields' => $this->resolveFields(),
            'record' => $record,
            'singular' => $this->singular,
        ]);
    }

    protected function resolveFields(): array
    {
        return array_map(function (array $field) {
            if (isset($field['options']) && is_callable($field['options'])) {
                $field['options'] = $field['options']();
            }
            return $field;
        }, $this->fields());
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function update(string $id): void
    {
        $model = $this->modelClass;
        $record = $model::find((int)$id);
        if (!$record) {
            flash('danger', ucfirst($this->singular) . ' não encontrado.');
            $this->redirect($this->route);
        }
        $this->save($record);
    }

    protected function save(?array $record): void
    {
        $data = $this->collectData();
        $data = $this->beforeSave($data, $record);
        $rules = $this->rulesFor($record);
        $errors = $this->validate($data, $rules);
        if ($errors) {
            $this->fail($errors, $this->route . ($record ? '/' . $record['id'] . '/editar' : '/novo'));
        }
        try {
            $model = $this->modelClass;
            if ($record) {
                $model::updateRow((int)$record['id'], $data);
                $id = (int)$record['id'];
                Audit::log('editar', $this->module, $id, 'Registro editado em ' . $this->title);
                flash('success', ucfirst($this->singular) . ' atualizado com sucesso.');
            } else {
                $id = $model::create($data);
                Audit::log('criar', $this->module, $id, 'Novo registro em ' . $this->title);
                flash('success', ucfirst($this->singular) . ' cadastrado com sucesso.');
            }
            clear_old();
            $this->afterSave($id, $data, $record);
            $this->redirect($this->route . '/' . $id);
        } catch (\PDOException $e) {
            flash('danger', 'Erro ao salvar: ' . ($e->getCode() === '23000' ? 'registro duplicado ou referência inválida.' : $e->getMessage()));
            keep_old($_POST);
            $this->redirect($this->route . ($record ? '/' . $record['id'] . '/editar' : '/novo'));
        }
    }

    protected function collectData(): array
    {
        $data = [];
        foreach ($this->fields() as $field) {
            $name = $field['name'];
            if (($field['type'] ?? '') === 'checkbox') {
                $data[$name] = isset($_POST[$name]) ? 1 : 0;
                continue;
            }
            if (($field['type'] ?? '') === 'money') {
                $data[$name] = parse_money($_POST[$name] ?? 0);
                continue;
            }
            $data[$name] = trim((string)($_POST[$name] ?? ''));
        }
        return $data;
    }

    protected function beforeSave(array $data, ?array $record): array
    {
        return $data;
    }

    protected function afterSave(int $id, array $data, ?array $record): void
    {
        $this->redirect($this->route . '/' . $id);
    }

    protected function rulesFor(?array $record): array
    {
        $rules = $this->rules;
        if ($record) {
            foreach ($rules as $field => $rule) {
                $rules[$field] = preg_replace('/unique:([a-zA-Z0-9_]+),([a-zA-Z0-9_]+)(,[^|]+)?/', 'unique:$1,$2,' . (int)$record['id'], $rule);
            }
        }
        return $rules;
    }

    public function destroy(string $id): void
    {
        $this->requirePost();
        $model = $this->modelClass;
        $record = $model::find((int)$id);
        if (!$record) {
            flash('danger', 'Registro não encontrado.');
            $this->redirect($this->route);
        }
        try {
            $model::deleteRow((int)$id);
            Audit::log('excluir', $this->module, (int)$id, 'Registro excluído: ' . json_encode($record, JSON_UNESCAPED_UNICODE));
            flash('success', ucfirst($this->singular) . ' excluído com sucesso.');
        } catch (\PDOException $e) {
            flash('danger', 'Não foi possível excluir: o registro possui vínculos (ordens de serviço, financeiro, histórico etc.).');
        }
        $this->redirect($this->route);
    }

    public function show(string $id): void
    {
        $model = $this->modelClass;
        $record = $model::find((int)$id);
        if (!$record) {
            flash('danger', 'Registro não encontrado.');
            $this->redirect($this->route);
        }
        $this->view($this->viewPrefix . '/show', [
            'pageTitle' => $this->title,
            'title' => $this->title,
            'record' => $record,
            'route' => $this->route,
            'singular' => $this->singular,
            'fields' => $this->resolveFields(),
        ]);
    }
}
