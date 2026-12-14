<?php
/** @var array $result */
/** @var string $q */
/** @var string $status */
/** @var array $statuses */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Ordens de Serviço</h1>
    <p class="text-secondary small mb-0"><?= number_format($result['total'], 0, ',', '.') ?> OS encontrada(s)</p>
  </div>
  <a href="<?= e(url('admin/os/nova')) ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nova OS</a>
</div>
<div class="card border-0 shadow-sm">
  <div class="card-body">
    <form class="row g-2 mb-3" method="get">
      <div class="col-md-4"><div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Nº OS, cliente, placa ou modelo"></div></div>
      <div class="col-md-3">
        <select class="form-select" name="status">
          <option value="">Todos os status</option>
          <?php foreach ($statuses as $k => $label): ?><option value="<?= e($k) ?>" <?= selected($status, $k) ?>><?= e($label) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2"><button class="btn btn-outline-primary w-100"><i class="bi bi-funnel me-1"></i>Filtrar</button></div>
    </form>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>OS</th><th>Cliente / Veículo</th><th>Mecânico</th><th>Entrada</th><th>Status</th><th class="text-end">Total</th><th class="text-end">Ações</th></tr></thead>
        <tbody>
        <?php if (!$result['rows']): ?><tr><td colspan="7" class="text-center text-secondary py-4">Nenhuma OS encontrada.</td></tr><?php endif; ?>
        <?php foreach ($result['rows'] as $o): ?>
          <tr>
            <td><a href="<?= e(url('admin/os/' . $o['id'])) ?>" class="fw-semibold"><?= e($o['number']) ?></a><div class="small text-secondary">#<?= (int)$o['id'] ?></div></td>
            <td><div class="fw-semibold"><?= e($o['client_name']) ?></div><div class="small text-secondary"><?= e($o['brand'] . ' ' . $o['model']) ?> · <?= e($o['plate'] ?: 'sem placa') ?></div></td>
            <td class="small"><?= e($o['mechanic_name'] ?: '—') ?></td>
            <td class="small"><?= e(datetimebr($o['entry_at'])) ?></td>
            <td><?= status_badge($o['status']) ?></td>
            <td class="text-end fw-semibold"><?= money($o['total']) ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('admin/os/' . $o['id'])) ?>" title="Abrir"><i class="bi bi-eye"></i></a>
              <a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/os/' . $o['id'] . '/editar')) ?>" title="Editar"><i class="bi bi-pencil"></i></a>
              <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('admin/os/' . $o['id'] . '/imprimir')) ?>" target="_blank" title="Imprimir"><i class="bi bi-printer"></i></a>
              <form class="d-inline" method="post" action="<?= e(url('admin/os/' . $o['id'] . '/excluir')) ?>" onsubmit="return confirm('Excluir a OS <?= e($o['number']) ?>? O estoque será estornado e os lançamentos vinculados serão removidos. Esta ação não pode ser desfeita.');">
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
      <?= pagination_links((int)$result['page'], (int)$result['total'], (int)$result['per_page'], ['q' => $q, 'status' => $status]) ?>
    </div>
  </div>
</div>
