<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Labels;
use App\Core\Validator;
use App\Models\User;

class UserController extends AdminController
{
    protected string $module = 'users';

    public function __construct()
    {
        parent::__construct();
        Auth::requireAdmin();
    }

    public function index(): void
    {
        $q = trim((string)$this->query('q', ''));
        $result = User::paginate($this->page(), $this->perPage(), $q);
        $this->view('users/index', [
            'pageTitle' => 'Usuários',
            'result' => $result,
            'q' => $q,
        ]);
    }

    public function create(): void
    {
        $this->form(null);
    }

    public function edit(string $id): void
    {
        $user = User::find((int)$id);
        if (!$user) {
            flash('danger', 'Usuário não encontrado.');
            $this->redirect('admin/usuarios');
        }
        $this->form($user);
    }

    private function form(?array $user): void
    {
        $role = $user['role'] ?? 'atendente';
        $custom = $user ? Auth::userModules((int)$user['id']) : [];
        $modules = $custom ?: (Labels::ROLE_MODULES[$role] ?? []);
        if (in_array('*', $modules, true)) $modules = array_keys(Labels::modules());
        $this->view('users/form', [
            'pageTitle' => $user ? 'Editar usuário' : 'Novo usuário',
            'user' => $user,
            'roles' => Labels::ROLES,
            'modules' => Labels::modules(),
            'selectedModules' => $modules,
        ]);
    }

    public function store(): void
    {
        $this->requirePost();
        $data = $this->collect(false);
        $errors = Validator::validate(array_merge($data, ['password' => $_POST['password'] ?? '']), [
            'name' => 'required|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:' . implode(',', array_keys(Labels::ROLES)),
        ]);
        if (!$data['active']) $data['active'] = 0;
        if ($errors) {
            keep_old($_POST);
            flash('danger', implode('<br>', array_values($errors)));
            $this->redirect('admin/usuarios/novo');
        }
        $data['password_hash'] = password_hash((string)$_POST['password'], PASSWORD_DEFAULT);
        $data = $this->applyPhoto($data, null);
        $id = User::create($data);
        $this->saveModules($id);
        Audit::log('criar', 'users', $id, 'Usuário criado: ' . $data['email']);
        flash('success', 'Usuário criado com sucesso.');
        $this->redirect('admin/usuarios');
    }

    public function update(string $id): void
    {
        $this->requirePost();
        $user = User::find((int)$id);
        if (!$user) {
            flash('danger', 'Usuário não encontrado.');
            $this->redirect('admin/usuarios');
        }
        $data = $this->collect(true);
        $rules = [
            'name' => 'required|max:120',
            'email' => 'required|email|max:150|unique:users,email,' . (int)$id,
            'role' => 'required|in:' . implode(',', array_keys(Labels::ROLES)),
        ];
        $password = (string)($_POST['password'] ?? '');
        if ($password !== '') $rules['password'] = 'min:8';
        $errors = Validator::validate(array_merge($data, ['password' => $password]), $rules);
        if ($errors) {
            keep_old($_POST);
            flash('danger', implode('<br>', array_values($errors)));
            $this->redirect('admin/usuarios/' . $id . '/editar');
        }
        if ((int)$user['id'] === Auth::id() && (!$data['active'] || $data['role'] !== 'admin')) {
            flash('danger', 'Você não pode desativar ou remover seu próprio acesso de administrador.');
            $this->redirect('admin/usuarios/' . $id . '/editar');
        }
        if ($user['role'] === 'admin' && ($data['role'] !== 'admin' || !$data['active'])) {
            $admins = (int)Database::value("SELECT COUNT(*) FROM users WHERE role = 'admin' AND active = 1");
            if ($admins <= 1) {
                flash('danger', 'É necessário manter ao menos um administrador ativo.');
                $this->redirect('admin/usuarios/' . $id . '/editar');
            }
        }
        if ($password !== '') $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        $data = $this->applyPhoto($data, $user);
        User::updateRow((int)$id, $data);
        $this->saveModules((int)$id);
        Audit::log('editar', 'users', (int)$id, 'Usuário atualizado: ' . $data['email']);
        flash('success', 'Usuário atualizado com sucesso.');
        $this->redirect('admin/usuarios');
    }

    public function destroy(string $id): void
    {
        $this->requirePost();
        $user = User::find((int)$id);
        if (!$user) {
            flash('danger', 'Usuário não encontrado.');
            $this->redirect('admin/usuarios');
        }
        if ((int)$user['id'] === Auth::id()) {
            flash('danger', 'Você não pode excluir seu próprio usuário.');
            $this->redirect('admin/usuarios');
        }
        if ($user['role'] === 'admin') {
            $admins = (int)Database::value("SELECT COUNT(*) FROM users WHERE role = 'admin'");
            if ($admins <= 1) {
                flash('danger', 'Não é possível excluir o único administrador.');
                $this->redirect('admin/usuarios');
            }
        }
        User::deleteRow((int)$id);
        $this->deletePhotoFile($user['photo_path'] ?? null);
        Audit::log('excluir', 'users', (int)$id, 'Usuário excluído: ' . $user['email']);
        flash('success', 'Usuário excluído.');
        $this->redirect('admin/usuarios');
    }

    private function collect(bool $isEdit): array
    {
        return [
            'name' => trim((string)$this->post('name', '')),
            'email' => strtolower(trim((string)$this->post('email', ''))),
            'role' => (string)$this->post('role', 'atendente'),
            'active' => isset($_POST['active']) ? 1 : ($isEdit ? 0 : 1),
        ];
    }

    private function applyPhoto(array $data, ?array $user): array
    {
        $old = $user['photo_path'] ?? null;
        if (!empty($_FILES['photo']['name'])) {
            try {
                $path = upload_file($_FILES['photo'], 'users');
            } catch (\Throwable $e) {
                flash('warning', 'Dados salvos, mas a foto não pôde ser enviada: ' . $e->getMessage());
                return $data;
            }
            if ($path) {
                $data['photo_path'] = $path;
                $this->deletePhotoFile($old);
            }
        } elseif ($this->post('photo_remove')) {
            $data['photo_path'] = null;
            $this->deletePhotoFile($old);
        }
        return $data;
    }

    private function deletePhotoFile(?string $path): void
    {
        if (!$path) return;
        $file = ROOT_PATH . '/uploads/' . $path;
        if (is_file($file)) @unlink($file);
    }

    private function saveModules(int $userId): void
    {
        Database::run('DELETE FROM user_modules WHERE user_id = ?', [$userId]);
        $selected = $_POST['modules'] ?? [];
        if (!is_array($selected)) $selected = [];
        $valid = array_keys(Labels::modules());
        foreach ($selected as $m) {
            if (in_array($m, $valid, true)) {
                Database::insert('user_modules', ['user_id' => $userId, 'module' => $m]);
            }
        }
    }
}
