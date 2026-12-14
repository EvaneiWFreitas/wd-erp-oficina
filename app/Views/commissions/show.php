<?php
/** @var array $commission */
/** @var array $statuses */
$c = $commission;
?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
  <div>
    <nav aria-label="breadcrumb"><ol class="breadcrumb small mb-1"><li class="breadcrumb-item"><a href="<?= e(url('admin/comissoes')) ?>">Comissões</a></li><li class="breadcrumb-item active">#<?= (int)$c['id'] ?></li></ol></nav>
    <h1 class="h4 mb-1">Comissão #<?= (int)$c['id'] ?>
      <span class="badge text-bg-<?= $c['status'] === 'paga' ? 'success' : ($c['status'] === 'cancelada' ? 'secondary' : 'warning') ?> align-middle"><?= e($statuses[$c['status']] ?? $c['status']) ?></span>
    </h1>
    <p class="text-secondary small mb-0"><?= e($c['mechanic_name'] ?: 'Mecânico removido') ?><?= $c['mechanic_specialty'] ? ' · ' . e($c['mechanic_specialty']) : '' ?></p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= e(url('admin/comissoes')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
    <a href="<?= e(url('admin/comissoes/' . $c['id'] . '/editar')) ?>" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Editar</a>
    <?php if ($c['status'] === 'pendente'): ?>
      <form class="d-inline" method="post" action="<?= e(url('admin/comissoes/' . $c['id'] . '/pagar')) ?>" onsubmit="return confirm('Marcar esta comissão como paga?');">
        <?= csrf_field() ?>
        <button class="btn btn-success"><i class="bi bi-cash-coin me-1"></i>Pagar</button>
      </form>
    <?php endif; ?>
    <form class="d-inline" method="post" action="<?= e(url('admin/comissoes/' . $c['id'] . '/excluir')) ?>" onsubmit="return confirm('Excluir esta comissão? Esta ação não pode ser desfeita.');">
      <?= csrf_field() ?>
      <button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Excluir</button>
    </form>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h6 mb-3">Dados da comissão</h2>
        <div class="row g-3 small">
          <div class="col-sm-6"><div class="text-secondary">Mecânico</div><div class="fw-semibold"><a href="<?= e(url('admin/funcionarios/' . $c['mechanic_id'])) ?>"><?= e($c['mechanic_name']) ?></a></div></div>
          <div class="col-sm-6"><div class="text-secondary">Ordem de serviço</div><div class="fw-semibold"><?= $c['os_number'] ? '<a href="' . e(url('admin/os/' . $c['work_order_id'])) . '">' . e($c['os_number']) . '</a>' : '—' ?></div></div>
          <div class="col-sm-4"><div class="text-secondary">Base (mão de obra)</div><div class="fw-semibold"><?= money($c['base_amount']) ?></div></div>
          <div class="col-sm-4"><div class="text-secondary">Percentual</div><div class="fw-semibold"><?= number_format((float)$c['pct'], 2, ',', '.') ?>%</div></div>
          <div class="col-sm-4"><div class="text-secondary">Valor da comissão</div><div class="fw-semibold"><?= money($c['amount']) ?></div></div>
          <div class="col-sm-6"><div class="text-secondary">Status</div><div class="fw-semibold"><?= e($statuses[$c['status']] ?? $c['status']) ?></div></div>
          <div class="col-sm-6"><div class="text-secondary">Gerada em</div><div class="fw-semibold"><?= e(datetimebr($c['created_at'])) ?></div></div>
          <div class="col-sm-6"><div class="text-secondary">Paga em</div><div class="fw-semibold"><?= $c['paid_at'] ? e(datetimebr($c['paid_at'])) : '—' ?></div></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <h2 class="h6 mb-2">Resumo</h2>
        <div class="display-6 fw-bold mb-1"><?= money($c['amount']) ?></div>
        <div class="small text-secondary"><?= number_format((float)$c['pct'], 2, ',', '.') ?>% sobre <?= money($c['base_amount']) ?> de mão de obra.</div>
      </div>
    </div>
  </div>
</div>
