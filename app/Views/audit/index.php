<?php
/** @var array $rows */
/** @var int $total */
/** @var int $page */
/** @var int $per_page */
/** @var string $q */
/** @var string $moduleFilter */
/** @var int $userId */
/** @var string $from */
/** @var string $to */
/** @var array $modules */
/** @var array $users */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Auditoria</h1>
    <p class="text-secondary small mb-0"><?= number_format($total, 0, ',', '.') ?> registro(s) de atividade no sistema</p>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <form class="row g-2 mb-3" method="get">
      <div class="col-md-3"><div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Detalhes ou ação"></div></div>
      <div class="col-md-2"><select class="form-select" name="modulo"><option value="">Todos os módulos</option><?php foreach ($modules as $m): ?><option value="<?= e($m) ?>" <?= selected($moduleFilter, $m) ?>><?= e($m) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-2"><select class="form-select" name="usuario"><option value="">Todos os usuários</option><?php foreach ($users as $u): ?><option value="<?= (int)$u['id'] ?>" <?= selected($userId, $u['id']) ?>><?= e($u['name']) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-2"><input class="form-control" type="date" name="from" value="<?= e($from) ?>" title="De"></div>
      <div class="col-md-2"><input class="form-control" type="date" name="to" value="<?= e($to) ?>" title="Até"></div>
      <div class="col-md-1"><button class="btn btn-outline-primary w-100"><i class="bi bi-funnel"></i></button></div>
    </form>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Data</th><th>Usuário</th><th>Ação</th><th>Módulo</th><th>Registro</th><th>Detalhes</th><th>IP</th></tr></thead>
        <tbody>
        <?php if (!$rows): ?><tr><td colspan="7" class="text-center text-secondary py-4">Nenhum registro encontrado.</td></tr><?php endif; ?>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td class="small text-nowrap"><?= e(datetimebr($row['created_at'])) ?></td>
            <td class="small"><?= e($row['user_name'] ?: '—') ?></td>
            <td><span class="badge text-bg-light border"><?= e($row['action']) ?></span></td>
            <td class="small"><?= e($row['module'] ?: '—') ?></td>
            <td class="small"><?= $row['record_id'] ? '#' . (int)$row['record_id'] : '—' ?></td>
            <td class="small"><?= e($row['details'] ?: '—') ?></td>
            <td class="small text-secondary"><?= e($row['ip'] ?: '—') ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3">
      <div class="small text-secondary">Página <?= (int)$page ?> de <?= max(1, (int)ceil($total / $per_page)) ?></div>
      <?= pagination_links((int)$page, (int)$total, (int)$per_page, ['q' => $q, 'modulo' => $moduleFilter, 'usuario' => $userId ?: '', 'from' => $from, 'to' => $to]) ?>
    </div>
  </div>
</div>
