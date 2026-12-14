<?php
/** @var array $result */
/** @var string $status */
/** @var int $mechanicId */
/** @var array $statuses */
/** @var array $mechanics */
/** @var array $totals */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Comissões</h1>
    <p class="text-secondary small mb-0">Comissões geradas automaticamente ao concluir ordens de serviço.</p>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-sm-4"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Pendente de pagamento</div><div class="h4 mb-0 text-warning"><?= money($totals['pendente']) ?></div></div></div></div>
  <div class="col-sm-4"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Já pago</div><div class="h4 mb-0 text-success"><?= money($totals['paga']) ?></div></div></div></div>
  <div class="col-sm-4"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Gerado neste mês</div><div class="h4 mb-0"><?= money($totals['mes']) ?></div></div></div></div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <form class="row g-2 mb-3" method="get">
      <div class="col-md-4"><select class="form-select" name="mecanico"><option value="">Todos os mecânicos</option><?php foreach ($mechanics as $id => $name): ?><option value="<?= (int)$id ?>" <?= selected($mechanicId, $id) ?>><?= e($name) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-3"><select class="form-select" name="status"><option value="">Todos os status</option><?php foreach ($statuses as $k => $label): ?><option value="<?= e($k) ?>" <?= selected($status, $k) ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-2"><button class="btn btn-outline-primary w-100"><i class="bi bi-funnel me-1"></i>Filtrar</button></div>
    </form>

    <form id="bulkForm" method="post" action="<?= e(url('admin/comissoes/pagar-lote')) ?>" onsubmit="return confirm('Marcar as comissões selecionadas como pagas?');">
      <?= csrf_field() ?>
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="small text-secondary">Marque as comissões pendentes para pagamento em lote.</div>
        <button class="btn btn-sm btn-success"><i class="bi bi-check2-all me-1"></i>Pagar selecionadas</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th style="width:30px"></th><th>Mecânico</th><th>OS</th><th class="text-end">Base</th><th class="text-end">%</th><th class="text-end">Comissão</th><th>Status</th><th>Data</th><th class="text-end">Ações</th></tr></thead>
        <tbody>
        <?php if (!$result['rows']): ?><tr><td colspan="9" class="text-center text-secondary py-4">Nenhuma comissão encontrada.</td></tr><?php endif; ?>
        <?php foreach ($result['rows'] as $c): ?>
          <tr>
            <td><?php if ($c['status'] === 'pendente'): ?><input class="form-check-input" type="checkbox" form="bulkForm" name="ids[]" value="<?= (int)$c['id'] ?>"><?php endif; ?></td>
            <td class="fw-semibold"><?= e($c['mechanic_name'] ?: 'Mecânico removido') ?></td>
            <td class="small"><?= $c['os_number'] ? e($c['os_number']) : '—' ?></td>
            <td class="text-end small"><?= money($c['base_amount']) ?></td>
            <td class="text-end small"><?= number_format((float)$c['pct'], 2, ',', '.') ?>%</td>
            <td class="text-end fw-semibold"><?= money($c['amount']) ?></td>
            <td><span class="badge text-bg-<?= $c['status'] === 'paga' ? 'success' : ($c['status'] === 'cancelada' ? 'secondary' : 'warning') ?>"><?= e($statuses[$c['status']] ?? $c['status']) ?></span></td>
            <td class="small"><?= e(datebr($c['created_at'])) ?><?= $c['paid_at'] ? '<div class="text-success">paga em ' . e(datebr($c['paid_at'])) . '</div>' : '' ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('admin/comissoes/' . $c['id'])) ?>" title="Visualizar"><i class="bi bi-eye"></i></a>
              <a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/comissoes/' . $c['id'] . '/editar')) ?>" title="Editar"><i class="bi bi-pencil"></i></a>
              <?php if ($c['status'] === 'pendente'): ?>
                <form class="d-inline" method="post" action="<?= e(url('admin/comissoes/' . $c['id'] . '/pagar')) ?>" onsubmit="return confirm('Marcar esta comissão como paga?');"><?= csrf_field() ?><button class="btn btn-sm btn-outline-success"><i class="bi bi-cash-coin me-1"></i>Pagar</button></form>
              <?php endif; ?>
              <form class="d-inline" method="post" action="<?= e(url('admin/comissoes/' . $c['id'] . '/excluir')) ?>" onsubmit="return confirm('Excluir esta comissão? Esta ação não pode ser desfeita.');">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-danger" title="Excluir"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3">
      <div class="small text-secondary">Página <?= (int)$result['page'] ?> de <?= max(1, (int)ceil($result['total'] / $result['per_page'])) ?></div>
      <?= pagination_links((int)$result['page'], (int)$result['total'], (int)$result['per_page'], ['status' => $status, 'mecanico' => $mechanicId ?: '']) ?>
    </div>
  </div>
</div>
