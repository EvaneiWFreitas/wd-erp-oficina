<?php
/** @var array|null $register */
/** @var array|null $summary */
/** @var array $movements */
/** @var array $history */
$methods = \App\Core\Labels::PAYMENT_METHODS;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Caixa</h1>
    <p class="text-secondary small mb-0">Controle de abertura, movimentações e fechamento do caixa.</p>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?= e(url('admin/financeiro/fluxo')) ?>"><i class="bi bi-graph-up me-1"></i>Fluxo de caixa</a>
    <a class="btn btn-outline-secondary" href="<?= e(url('admin/financeiro/contas-receber')) ?>"><i class="bi bi-arrow-down-circle me-1"></i>A receber</a>
    <a class="btn btn-outline-secondary" href="<?= e(url('admin/financeiro/contas-pagar')) ?>"><i class="bi bi-arrow-up-circle me-1"></i>A pagar</a>
  </div>
</div>

<?php if (!$register): ?>
  <div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
      <h2 class="h6 mb-3"><i class="bi bi-unlock me-1"></i>Abrir caixa</h2>
      <form method="post" action="<?= e(url('admin/financeiro/caixa/abrir')) ?>" class="row g-3 align-items-end">
        <?= csrf_field() ?>
        <div class="col-md-3"><label class="form-label">Saldo inicial (fundo de troco)</label><input class="form-control" name="opening_balance" value="0,00"></div>
        <div class="col-md-6"><label class="form-label">Observações</label><input class="form-control" name="notes" maxlength="255" placeholder="Opcional"></div>
        <div class="col-md-3"><button class="btn btn-success w-100"><i class="bi bi-play-circle me-1"></i>Abrir caixa</button></div>
      </form>
    </div>
  </div>
<?php else: ?>
  <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div><i class="bi bi-unlock me-1"></i>Caixa aberto em <?= e(datetimebr($register['opened_at'])) ?>.</div>
    <div class="small">Movimentações financeiras com baixa são lançadas automaticamente neste caixa.</div>
  </div>
  <div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Saldo inicial</div><div class="h4 mb-0"><?= money($summary['opening']) ?></div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Entradas</div><div class="h4 mb-0 text-success"><?= money($summary['in']) ?></div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Saídas</div><div class="h4 mb-0 text-danger"><?= money($summary['out']) ?></div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Saldo atual</div><div class="h4 mb-0 text-primary"><?= money($summary['balance']) ?></div></div></div></div>
  </div>

  <div class="row g-3">
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
          <h2 class="h6 mb-3"><i class="bi bi-plus-slash-minus me-1"></i>Nova movimentação manual</h2>
          <form method="post" action="<?= e(url('admin/financeiro/caixa/movimentar')) ?>" class="row g-2">
            <?= csrf_field() ?>
            <div class="col-6"><label class="form-label small">Tipo</label><select class="form-select" name="type"><option value="entrada">Entrada</option><option value="saida">Saída</option></select></div>
            <div class="col-6"><label class="form-label small">Valor</label><input class="form-control" name="amount" required placeholder="0,00"></div>
            <div class="col-12"><label class="form-label small">Descrição</label><input class="form-control" name="description" required maxlength="200" placeholder="Ex.: troco, sangria, despesa avulsa"></div>
            <div class="col-12"><label class="form-label small">Forma</label><select class="form-select" name="payment_method"><?php foreach ($methods as $k => $label): ?><option value="<?= e($k) ?>" <?= selected('dinheiro', $k) ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
            <div class="col-12"><button class="btn btn-primary w-100"><i class="bi bi-check2 me-1"></i>Lançar movimentação</button></div>
          </form>
        </div>
      </div>
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <h2 class="h6 mb-3"><i class="bi bi-lock me-1"></i>Fechar caixa</h2>
          <form method="post" action="<?= e(url('admin/financeiro/caixa/fechar')) ?>" class="row g-2" onsubmit="return confirm('Fechar o caixa agora?');">
            <?= csrf_field() ?>
            <div class="col-12"><label class="form-label small">Saldo contado (dinheiro em espécie)</label><input class="form-control" name="closing_balance" value="<?= e(number_format($summary['balance'], 2, ',', '')) ?>"></div>
            <div class="col-12"><label class="form-label small">Observações</label><textarea class="form-control" name="notes" rows="2" maxlength="255"></textarea></div>
            <div class="col-12"><button class="btn btn-outline-danger w-100"><i class="bi bi-lock me-1"></i>Fechar caixa</button></div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <h2 class="h6 mb-3">Movimentações do caixa atual</h2>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead><tr><th>Hora</th><th>Tipo</th><th>Descrição</th><th>Forma</th><th>Usuário</th><th class="text-end">Valor</th></tr></thead>
              <tbody>
              <?php if (!$movements): ?><tr><td colspan="6" class="text-center text-secondary py-4">Nenhuma movimentação neste caixa.</td></tr><?php endif; ?>
              <?php foreach ($movements as $m): ?>
                <tr>
                  <td class="small"><?= $m['created_at'] ? e(date('H:i', strtotime($m['created_at']))) : '—' ?></td>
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
    </div>
  </div>
<?php endif; ?>

<div class="card border-0 shadow-sm mt-3">
  <div class="card-body">
    <h2 class="h6 mb-3">Histórico de caixas</h2>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>#</th><th>Abertura</th><th>Fechamento</th><th>Saldo inicial</th><th>Saldo final</th><th>Operadores</th><th>Status</th><th class="text-end">Ações</th></tr></thead>
        <tbody>
        <?php if (!$history): ?><tr><td colspan="8" class="text-center text-secondary py-4">Nenhum caixa registrado.</td></tr><?php endif; ?>
        <?php foreach ($history as $h): ?>
          <tr>
            <td><?= (int)$h['id'] ?></td>
            <td class="small"><?= e(datetimebr($h['opened_at'])) ?></td>
            <td class="small"><?= $h['closed_at'] ? e(datetimebr($h['closed_at'])) : '—' ?></td>
            <td class="small"><?= money($h['opening_balance']) ?></td>
            <td class="small"><?= $h['closed_at'] ? money($h['closing_balance']) : '—' ?></td>
            <td class="small"><?= e($h['opened_by_name'] ?: '—') ?><?= $h['closed_by_name'] ? ' / ' . e($h['closed_by_name']) : '' ?></td>
            <td><?= status_badge($h['status']) ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('admin/financeiro/caixa/' . $h['id'])) ?>" title="Visualizar"><i class="bi bi-eye"></i></a>
              <?php if ($h['status'] !== 'aberto'): ?>
                <form class="d-inline" method="post" action="<?= e(url('admin/financeiro/caixa/' . $h['id'] . '/excluir')) ?>" onsubmit="return confirm('Excluir o caixa #<?= (int)$h['id'] ?> e todas as suas movimentações? Esta ação não pode ser desfeita.');">
                  <?= csrf_field() ?>
                  <button class="btn btn-sm btn-outline-danger" title="Excluir"><i class="bi bi-trash"></i></button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
