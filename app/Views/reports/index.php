<?php
/** @var string $from */
/** @var string $to */
/** @var array $summary */
/** @var array $byStatus */
/** @var array $topServices */
/** @var array $topParts */
/** @var array $stock */
/** @var array $statusLabels */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Relatórios</h1>
    <p class="text-secondary small mb-0">Indicadores do período de <?= e(datebr($from)) ?> a <?= e(datebr($to)) ?></p>
  </div>
  <form class="d-flex gap-2" method="get">
    <input class="form-control" type="date" name="from" value="<?= e($from) ?>">
    <input class="form-control" type="date" name="to" value="<?= e($to) ?>">
    <button class="btn btn-outline-primary"><i class="bi bi-funnel me-1"></i>Aplicar</button>
  </form>
</div>

<div class="row g-3 mb-3">
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Faturamento (OS concluídas)</div><div class="h4 mb-0 text-success"><?= money($summary['revenue']) ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">OS abertas no período</div><div class="h4 mb-0"><?= (int)$summary['os_qty'] ?></div><div class="small text-secondary">Ticket médio: <?= money($summary['ticket']) ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Recebimentos efetivados</div><div class="h4 mb-0 text-success"><?= money($summary['received']) ?></div><div class="small text-secondary">Pagamentos: <?= money($summary['paid']) ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Resultado financeiro</div><div class="h4 mb-0 <?= $summary['balance'] >= 0 ? 'text-primary' : 'text-danger' ?>"><?= money($summary['balance']) ?></div><div class="small text-secondary">Comissões no período: <?= money($summary['commissions']) ?></div></div></div></div>
</div>

<div class="row g-3 mb-3">
  <div class="col-sm-4"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Novos clientes</div><div class="h4 mb-0"><?= (int)$summary['new_clients'] ?></div></div></div></div>
  <div class="col-sm-4"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Agendamentos no período</div><div class="h4 mb-0"><?= (int)$summary['appointments'] ?></div></div></div></div>
  <div class="col-sm-4"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Estoque (custo / venda)</div><div class="h5 mb-0"><?= money($stock['cost']) ?> <span class="text-secondary">/</span> <?= money($stock['price']) ?></div><div class="small text-secondary"><?= (int)$stock['items'] ?> item(ns) ativo(s)</div></div></div></div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">OS por status no período</h2>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Status</th><th class="text-end">Qtd.</th><th class="text-end">Valor</th></tr></thead>
            <tbody>
            <?php if (!$byStatus): ?><tr><td colspan="3" class="text-center text-secondary py-3">Sem dados no período.</td></tr><?php endif; ?>
            <?php foreach ($byStatus as $row): ?>
              <tr><td><?= status_badge($row['status']) ?></td><td class="text-end"><?= (int)$row['qty'] ?></td><td class="text-end"><?= money($row['total']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h6 mb-3">Estoque baixo</h2>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Peça</th><th class="text-end">Estoque</th><th class="text-end">Mínimo</th></tr></thead>
            <tbody>
            <?php if (!$stock['low']): ?><tr><td colspan="3" class="text-center text-secondary py-3">Nenhuma peça abaixo do mínimo.</td></tr><?php endif; ?>
            <?php foreach (array_slice($stock['low'], 0, 10) as $p): ?>
              <tr><td><a href="<?= e(url('admin/estoque/' . $p['id'])) ?>"><?= e($p['name']) ?></a></td><td class="text-end text-danger"><?= rtrim(rtrim(number_format((float)$p['stock_qty'], 2, ',', '.'), '0'), ',') ?></td><td class="text-end"><?= rtrim(rtrim(number_format((float)$p['min_stock'], 2, ',', '.'), '0'), ',') ?></td></tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">Serviços mais faturados</h2>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Serviço</th><th class="text-end">Qtd.</th><th class="text-end">Total</th></tr></thead>
            <tbody>
            <?php if (!$topServices): ?><tr><td colspan="3" class="text-center text-secondary py-3">Sem serviços concluídos no período.</td></tr><?php endif; ?>
            <?php foreach ($topServices as $s): ?>
              <tr><td><?= e($s['description']) ?></td><td class="text-end"><?= rtrim(rtrim(number_format((float)$s['qty'], 2, ',', '.'), '0'), ',') ?></td><td class="text-end"><?= money($s['total']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h6 mb-3">Peças mais faturadas</h2>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Peça</th><th class="text-end">Qtd.</th><th class="text-end">Total</th></tr></thead>
            <tbody>
            <?php if (!$topParts): ?><tr><td colspan="3" class="text-center text-secondary py-3">Sem peças faturadas no período.</td></tr><?php endif; ?>
            <?php foreach ($topParts as $p): ?>
              <tr><td><?= e($p['description']) ?></td><td class="text-end"><?= rtrim(rtrim(number_format((float)$p['qty'], 2, ',', '.'), '0'), ',') ?></td><td class="text-end"><?= money($p['total']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
