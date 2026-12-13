<?php
/** @var ?array $user */
/** @var array $roles */
/** @var array $modules */
/** @var array $selectedModules */
$action = $user ? url('admin/usuarios/' . $user['id']) : url('admin/usuarios');
$role = old('role', $user['role'] ?? 'atendente');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0"><?= $user ? 'Editar usuário' : 'Novo usuário' ?></h1>
  <a href="<?= e(url('admin/usuarios')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>
<form method="post" action="<?= e($action) ?>" class="row g-3" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="col-lg-5">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h6 mb-3">Dados de acesso</h2>
        <div class="mb-3">
          <label class="form-label">Foto do usuário</label>
          <div class="d-flex align-items-center gap-3">
            <?php if (!empty($user['photo_path'])): ?>
              <img class="avatar" style="width:48px;height:48px" src="<?= e(medias($user['photo_path'])) ?>" alt="Foto atual">
            <?php else: ?>
              <span class="avatar" style="width:48px;height:48px"><?= e(initials($user['name'] ?? 'U')) ?></span>
            <?php endif; ?>
            <div class="flex-grow-1">
              <input class="form-control" type="file" name="photo" accept="image/png,image/jpeg,image/webp">
              <?php if (!empty($user['photo_path'])): ?>
                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="photo_remove" value="1" id="photoRemove"><label class="form-check-label small text-secondary" for="photoRemove">Remover foto</label></div>
              <?php else: ?>
                <div class="form-text">PNG, JPG ou WEBP, até 8MB. A foto aparece no topo do painel ao entrar no sistema.</div>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="mb-3"><label class="form-label">Nome *</label><input class="form-control" name="name" value="<?= e(old('name', $user['name'] ?? '')) ?>" required></div>
        <div class="mb-3"><label class="form-label">E-mail *</label><input class="form-control" type="email" name="email" value="<?= e(old('email', $user['email'] ?? '')) ?>" required></div>
        <div class="mb-3"><label class="form-label">Perfil *</label>
          <select class="form-select" name="role" required>
            <?php foreach ($roles as $k => $label): ?><option value="<?= e($k) ?>" <?= selected($role, $k) ?>><?= e($label) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Senha <?= $user ? '(deixe em branco para manter)' : '*' ?></label>
          <input class="form-control" type="password" name="password" autocomplete="new-password" <?= $user ? '' : 'required' ?> placeholder="Mínimo 8 caracteres">
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" role="switch" name="active" id="activeUser" value="1" <?= checked(old('active', $user['active'] ?? 1)) ?>>
          <label class="form-check-label" for="activeUser">Usuário ativo</label>
        </div>
      </div>
      <div class="card-footer bg-body d-flex justify-content-end gap-2 py-3">
        <a href="<?= e(url('admin/usuarios')) ?>" class="btn btn-outline-secondary">Cancelar</a>
        <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Salvar usuário</button>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h6 mb-1">Permissões por módulo</h2>
        <p class="small text-secondary">Administradores têm acesso total independentemente das marcações. Para os demais perfis, os módulos marcados serão liberados.</p>
        <div class="row g-2">
          <?php foreach ($modules as $key => $label): ?>
            <div class="col-sm-6">
              <div class="form-check border rounded p-2 ps-4">
                <input class="form-check-input" type="checkbox" name="modules[]" value="<?= e($key) ?>" id="mod_<?= e($key) ?>" <?= in_array($key, $selectedModules, true) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="mod_<?= e($key) ?>"><?= e($label) ?></label>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</form>
