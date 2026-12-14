<?php
/** @var array $result */
/** @var string $q */
/** @var string $status */
/** @var array $statuses */
/** @var array $totals */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Compras</h1>
    <p class="text-secondary small mb-0"><?= number_format($result['total'], 0, ',', '.') ?> compra(s) registrada(s)</p>
  </div>
  <a class="btn btn-primary" href="<?= e(url('admin/compras/nova')) ?>"><i class="bi bi-plus-lg me-1"></i>Nova compra</a>
</div>

<div class="row g-3 mb-3">
  <div class="col-sm-6"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Compras em aberto</div><div class="h4 mb-0 text-warning"><?= money($totals['abertas']) ?></div></div></div></div>
  <div class="col-sm-6"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Recebido neste mês</div><div class="h4 mb-0 text-success"><?= money($totals['recebidas_mes']) ?></div></div></div></div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <form class="row g-2 mb-3" method="get">
      <div class="col-md-5"><div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Número da compra ou fornecedor"></div></div>
      <div class="col-md-3"><select class="form-select" name="status"><option value="">Todos os status</option><?php foreach ($statuses as $k => $label): ?><option value="<?= e($k) ?>" <?= selected($status, $k) ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-2"><button class="btn btn-outline-primary w-100"><i class="bi bi-funnel me-1"></i>Filtrar</button></div>
    </form>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Número</th><th>Fornecedor</th><th>Status</th><th class="text-end">Total</th><th>Criada em</th><th>Recebida em</th><th class="text-end">Ações</th></tr></thead>
        <tbody>
        <?php if (!$result['rows']): ?><tr><td colspan="7" class="text-center text-secondary py-4">Nenhuma compra encontrada.</td></tr><?php endif; ?>
        <?php foreach ($result['rows'] as $p): ?>
          <tr>
            <td class="fw-semibold"><?= e($p['number']) ?></td>
            <td><?= e($p['supplier_name'] ?: '—') ?></td>
            <td><span class="badge text-bg-<?= $p['status'] === 'recebido' ? 'success' : ($p['status'] === 'cancelado' ? 'secondary' : 'warning') ?>"><?= e($statuses[$p['status']] ?? $p['status']) ?></span></td>
            <td class="text-end fw-semibold"><?= money($p['total']) ?></td>
            <td class="small"><?= e(datebr($p['created_at'])) ?></td>
            <td class="small"><?= $p['received_at'] ? e(datebr($p['received_at'])) : '—' ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/compras/' . $p['id'])) ?>" title="Abrir"><i class="bi bi-eye"></i></a>
              <?php if ($p['status'] === 'solicitado'): ?><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('admin/compras/' . $p['id'] . '/editar')) ?>" title="Editar"><i class="bi bi-pencil"></i></a><?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3">
      <div class="small text-secondary">Página <?= (int)$result['page'] ?> de <?= max(1, (int)ceil($result['total'] / $result['per_page'])) ?></div>
      <?= pagination_links((int)$result['page'], (int)$result['total'], (int)$result['per_page'], ['q' => $q, 'status' => $status]) ?>
    </div>
  </div>
</div>
