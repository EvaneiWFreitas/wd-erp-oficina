<?php
/** @var array $register */
/** @var array $summary */
/** @var array $movements */
$methods = \App\Core\Labels::PAYMENT_METHODS;
$isOpen = $register['status'] === 'aberto';
?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
  <div>
    <nav aria-label="breadcrumb"><ol class="breadcrumb small mb-1"><li class="breadcrumb-item"><a href="<?= e(url('admin/financeiro/caixa')) ?>">Caixa</a></li><li class="breadcrumb-item active">#<?= (int)$register['id'] ?></li></ol></nav>
    <h1 class="h4 mb-1">Caixa #<?= (int)$register['id'] ?> <?= status_badge($register['status']) ?></h1>
    <p class="text-secondary small mb-0">Aberto em <?= e(datetimebr($register['opened_at'])) ?> por <?= e($register['opened_by_name'] ?: 'sistema') ?><?= $register['closed_at'] ? ' · Fechado em ' . e(datetimebr($register['closed_at'])) . ' por ' . e($register['closed_by_name'] ?: 'sistema') : '' ?></p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= e(url('admin/financeiro/caixa')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
    <?php if (!$isOpen): ?>
      <form class="d-inline" method="post" action="<?= e(url('admin/financeiro/caixa/' . $register['id'] . '/excluir')) ?>" onsubmit="return confirm('Excluir o caixa #<?= (int)$register['id'] ?> e todas as suas movimentações? Esta ação não pode ser desfeita.');">
        <?= csrf_field() ?>
        <button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Excluir caixa</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Saldo inicial</div><div class="h4 mb-0"><?= money($summary['opening']) ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Entradas</div><div class="h4 mb-0 text-success"><?= money($summary['in']) ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Saídas</div><div class="h4 mb-0 text-danger"><?= money($summary['out']) ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Saldo calculado</div><div class="h4 mb-0 text-primary"><?= money($summary['balance']) ?></div></div></div></div>
</div>

<?php if ($register['closing_balance'] !== null): ?>
  <div class="alert alert-<?= abs((float)$register['closing_balance'] - (float)$summary['balance']) < 0.01 ? 'success' : 'warning' ?> small">
    Saldo informado no fechamento: <strong><?= money($register['closing_balance']) ?></strong>
    · Diferença para o saldo calculado: <strong><?= money((float)$register['closing_balance'] - (float)$summary['balance']) ?></strong>
  </div>
<?php endif; ?>

<?php if ($register['notes']): ?>
  <div class="card border-0 shadow-sm mb-3"><div class="card-body small"><span class="text-secondary">Observações:</span> <?= nl2br(e($register['notes'])) ?></div></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <h2 class="h6 mb-3">Movimentações (<?= count($movements) ?>)</h2>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Hora</th><th>Tipo</th><th>Descrição</th><th>Forma</th><th>Usuário</th><th class="text-end">Valor</th></tr></thead>
        <tbody>
        <?php if (!$movements): ?><tr><td colspan="6" class="text-center text-secondary py-4">Nenhuma movimentação neste caixa.</td></tr><?php endif; ?>
        <?php foreach ($movements as $m): ?>
          <tr>
            <td class="small"><?= $m['created_at'] ? e(datetimebr($m['created_at'])) : '—' ?></td>
            <td><span class="badge text-bg-<?= $m['type'] === 'entrada' ? 'success' : 'danger' ?>"><?= $m['type'] === 'entrada' ? 'Entrada' : 'Saída' ?></span></td>
            <td class="small"><?= e($m['description']) ?><?= $m['ref_type'] === 'account' ? ' <span class="badge text-bg-light border">conta</span>' : '' ?></td>
            <td class="small"><?= e($methods[$m['payment_method']] ?? ($m['payment_method'] ?: '—')) ?></td>
            <td class="small"><?= e($m['user_name'] ?: '—') ?></td>
            <td class="text-end fw-semibold <?= $m['type'] === 'entrada' ? 'text-success' : 'text-danger' ?>"><?= ($m['type'] === 'entrada' ? '+' : '−') . ' ' . money($m['amount']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
