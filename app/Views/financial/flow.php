<?php
/** @var string $from */
/** @var string $to */
/** @var array $days */
/** @var array $totals */
/** @var array|null $cashRegister */
$inTotal = 0.0;
$outTotal = 0.0;
foreach ($days as $d) {
    $inTotal += $d['receber']['total'] ?? 0;
    $outTotal += $d['pagar']['total'] ?? 0;
}
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Fluxo de Caixa</h1>
    <p class="text-secondary small mb-0">Movimentações efetivadas (contas quitadas) entre <?= e(datebr($from)) ?> e <?= e(datebr($to)) ?></p>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?= e(url('admin/financeiro/contas-receber')) ?>"><i class="bi bi-arrow-down-circle me-1"></i>A receber</a>
    <a class="btn btn-outline-secondary" href="<?= e(url('admin/financeiro/contas-pagar')) ?>"><i class="bi bi-arrow-up-circle me-1"></i>A pagar</a>
    <a class="btn btn-primary" href="<?= e(url('admin/financeiro/caixa')) ?>"><i class="bi bi-cash-stack me-1"></i>Caixa</a>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Entradas no período</div><div class="h4 mb-0 text-success"><?= money($inTotal) ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Saídas no período</div><div class="h4 mb-0 text-danger"><?= money($outTotal) ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Resultado</div><div class="h4 mb-0 <?= $inTotal - $outTotal >= 0 ? 'text-primary' : 'text-danger' ?>"><?= money($inTotal - $outTotal) ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Pendente a receber / a pagar</div><div class="h6 mb-0 text-primary"><?= money($totals['receber']['open']) ?></div><div class="h6 mb-0 text-danger"><?= money($totals['pagar']['open']) ?></div></div></div></div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <form class="row g-2 mb-3" method="get">
      <div class="col-md-3"><label class="form-label small">De</label><input class="form-control" type="date" name="from" value="<?= e($from) ?>"></div>
      <div class="col-md-3"><label class="form-label small">Até</label><input class="form-control" type="date" name="to" value="<?= e($to) ?>"></div>
      <div class="col-md-2 d-flex align-items-end"><button class="btn btn-outline-primary w-100"><i class="bi bi-funnel me-1"></i>Filtrar</button></div>
    </form>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Dia</th><th class="text-end">Recebimentos</th><th class="text-end">Pagamentos</th><th class="text-end">Saldo do dia</th></tr></thead>
        <tbody>
        <?php if (!$days): ?><tr><td colspan="4" class="text-center text-secondary py-4">Sem movimentações efetivadas no período.</td></tr><?php endif; ?>
        <?php foreach ($days as $day => $d): $in = $d['receber']['total'] ?? 0; $out = $d['pagar']['total'] ?? 0; ?>
          <tr>
            <td class="fw-semibold"><?= e(datebr($day)) ?></td>
            <td class="text-end text-success"><?= money($in) ?><div class="small text-secondary"><?= (int)($d['receber']['qty'] ?? 0) ?> conta(s)</div></td>
            <td class="text-end text-danger"><?= money($out) ?><div class="small text-secondary"><?= (int)($d['pagar']['qty'] ?? 0) ?> conta(s)</div></td>
            <td class="text-end fw-semibold <?= $in - $out >= 0 ? 'text-primary' : 'text-danger' ?>"><?= money($in - $out) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
        <?php if ($days): ?>
        <tfoot><tr class="fw-semibold"><td>Total</td><td class="text-end text-success"><?= money($inTotal) ?></td><td class="text-end text-danger"><?= money($outTotal) ?></td><td class="text-end <?= $inTotal - $outTotal >= 0 ? 'text-primary' : 'text-danger' ?>"><?= money($inTotal - $outTotal) ?></td></tr></tfoot>
        <?php endif; ?>
      </table>
    </div>
  </div>
</div>
