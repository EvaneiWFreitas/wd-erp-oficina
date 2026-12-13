<?php
/** @var array $part */
/** @var array $movements */
$low = (float)$part['stock_qty'] <= (float)$part['min_stock'];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1"><?= e($part['name']) ?></h1>
    <p class="text-secondary small mb-0"><span class="font-monospace"><?= e($part['code']) ?></span> · <?= e($part['category'] ?: 'Sem categoria') ?> · <?= e($part['brand'] ?: '') ?></p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= e(url('admin/estoque')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <a href="<?= e(url('admin/estoque/' . $part['id'] . '/editar')) ?>" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Editar</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="row g-3 mb-3">
      <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-label">Estoque atual</div><div class="stat-value <?= $low ? 'text-danger' : 'text-success' ?>"><?= number_format((float)$part['stock_qty'], 0, ',', '.') ?></div><div class="small text-secondary">mínimo <?= number_format((float)$part['min_stock'], 0, ',', '.') ?></div></div></div>
      <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-label">Custo</div><div class="stat-value" style="font-size:1.1rem"><?= money($part['cost']) ?></div></div></div>
      <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-label">Venda</div><div class="stat-value" style="font-size:1.1rem"><?= money($part['price']) ?></div></div></div>
      <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-label">Margem</div><div class="stat-value" style="font-size:1.1rem"><?= (float)$part['price'] > 0 ? number_format((((float)$part['price'] - (float)$part['cost']) / (float)$part['price']) * 100, 1, ',', '.') . '%' : '—' ?></div></div></div>
    </div>
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h6 mb-3">Histórico de movimentações</h2>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Data</th><th>Tipo</th><th>Qtd.</th><th>Motivo</th><th>Usuário</th></tr></thead>
            <tbody>
            <?php if (!$movements): ?><tr><td colspan="5" class="text-center text-secondary py-3">Nenhuma movimentação registrada.</td></tr><?php endif; ?>
            <?php foreach ($movements as $m): ?>
              <tr>
                <td class="small"><?= e(datetimebr($m['created_at'])) ?></td>
                <td><?= $m['type'] === 'entrada' ? '<span class="badge text-bg-success">Entrada</span>' : ($m['type'] === 'saida' ? '<span class="badge text-bg-danger">Saída</span>' : '<span class="badge text-bg-warning">Ajuste</span>') ?></td>
                <td class="fw-semibold"><?= number_format((float)$m['qty'], 0, ',', '.') ?></td>
                <td class="small"><?= e($m['reason'] ?: '—') ?><?= $m['ref_type'] === 'work_order' ? ' <span class="text-secondary">(OS #' . (int)$m['ref_id'] . ')</span>' : '' ?></td>
                <td class="small text-secondary"><?= e($m['user_name'] ?: 'sistema') ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3"><i class="bi bi-arrow-left-right me-1"></i>Movimentar estoque</h2>
        <form method="post" action="<?= e(url('admin/estoque/' . $part['id'] . '/movimentar')) ?>" class="row g-2">
          <?= csrf_field() ?>
          <div class="col-12">
            <label class="form-label">Tipo</label>
            <select class="form-select" name="type" required>
              <option value="entrada">Entrada</option>
              <option value="saida">Saída</option>
              <option value="ajuste">Ajuste (define saldo)</option>
            </select>
          </div>
          <div class="col-6"><label class="form-label">Quantidade</label><input class="form-control" type="number" step="0.01" name="qty" required></div>
          <div class="col-6"><label class="form-label">Custo unit. (entrada)</label><input class="form-control" type="text" inputmode="decimal" data-money name="unit_cost" placeholder="<?= e(number_format((float)$part['cost'], 2, ',', '.')) ?>"></div>
          <div class="col-12"><label class="form-label">Motivo / observação</label><input class="form-control" name="reason" placeholder="Ex.: compra de fornecedor, perda, ajuste de inventário"></div>
          <div class="col-12"><button class="btn btn-primary w-100"><i class="bi bi-check2 me-1"></i>Registrar movimentação</button></div>
        </form>
      </div>
    </div>
    <div class="card border-0 shadow-sm">
      <div class="card-body small">
        <h2 class="h6 mb-3">Detalhes</h2>
        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Fornecedor</span><span><?= e(\App\Models\Supplier::find((int)($part['supplier_id'] ?? 0))['name'] ?? '—') ?></span></div>
        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Fabricante</span><span><?= e($part['manufacturer'] ?: '—') ?></span></div>
        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Código de barras</span><span><?= e($part['barcode'] ?: '—') ?></span></div>
        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Localização</span><span><?= e($part['location'] ?: '—') ?></span></div>
        <div class="d-flex justify-content-between py-1"><span class="text-secondary">Situação</span><span><?= $part['active'] ? 'Ativo' : 'Inativo' ?></span></div>
      </div>
    </div>
  </div>
</div>
