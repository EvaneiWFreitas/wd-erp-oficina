<?php
/** @var array $result */
/** @var string $q */
use App\Core\Auth;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Usuários e permissões</h1>
    <p class="text-secondary small mb-0"><?= (int)$result['total'] ?> usuário(s) cadastrado(s)</p>
  </div>
  <a href="<?= e(url('admin/usuarios/novo')) ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Novo usuário</a>
</div>
<div class="card border-0 shadow-sm">
  <div class="card-body">
    <form class="row g-2 mb-3" method="get">
      <div class="col-md-5"><div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Nome ou e-mail"></div></div>
      <div class="col-md-2"><button class="btn btn-outline-primary w-100">Pesquisar</button></div>
    </form>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Usuário</th><th>Perfil</th><th>Situação</th><th>Último acesso</th><th class="text-end">Ações</th></tr></thead>
        <tbody>
        <?php foreach ($result['rows'] as $u): ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <?php if (!empty($u['photo_path'])): ?>
                  <img class="avatar" style="width:34px;height:34px" src="<?= e(medias($u['photo_path'])) ?>" alt="">
                <?php else: ?>
                  <span class="avatar" style="width:34px;height:34px;font-size:.7rem"><?= e(initials($u['name'])) ?></span>
                <?php endif; ?>
                <div><div class="fw-semibold"><?= e($u['name']) ?><?= (int)$u['id'] === Auth::id() ? ' <span class="badge text-bg-info">você</span>' : '' ?></div><div class="small text-secondary"><?= e($u['email']) ?></div></div>
              </div>
            </td>
            <td><span class="badge text-bg-secondary"><?= e(role_label($u['role'])) ?></span></td>
            <td><?= $u['active'] ? '<span class="badge text-bg-success">Ativo</span>' : '<span class="badge text-bg-danger">Inativo</span>' ?></td>
            <td class="small text-secondary"><?= e(datetimebr($u['last_login'])) ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/usuarios/' . $u['id'] . '/editar')) ?>"><i class="bi bi-pencil"></i></a>
              <?php if ((int)$u['id'] !== Auth::id()): ?>
                <form class="d-inline" method="post" action="<?= e(url('admin/usuarios/' . $u['id'] . '/excluir')) ?>" onsubmit="return confirm('Excluir este usuário?');"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$result['rows']): ?><tr><td colspan="5" class="text-center text-secondary py-4">Nenhum usuário encontrado.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="mt-3"><?= pagination_links((int)$result['page'], (int)$result['total'], (int)$result['per_page'], ['q' => $q]) ?></div>
  </div>
</div>
