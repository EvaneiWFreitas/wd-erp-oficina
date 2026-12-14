<?php
/** @var array $purchase */
/** @var array $items */
/** @var array $parts */
/** @var array $statuses */
/** @var string $defaultDue */
$isOpen = $purchase['status'] === 'solicitado';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Compra <?= e($purchase['number']) ?> <span class="badge text-bg-<?= $purchase['status'] === 'recebido' ? 'success' : ($purchase['status'] === 'cancelado' ? 'secondary' : 'warning') ?> align-middle"><?= e($statuses[$purchase['status']] ?? $purchase['status']) ?></span></h1>
    <p class="text-secondary small mb-0">Fornecedor: <?= e($purchase['supplier_name'] ?: 'não informado') ?> · Criada em <?= e(datetimebr($purchase['created_at'])) ?><?= $purchase['received_at'] ? ' · Recebida em ' . e(datetimebr($purchase['received_at'])) : '' ?></p>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?= e(url('admin/compras')) ?>"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
    <?php if ($isOpen): ?>
      <a class="btn btn-outline-primary" href="<?= e(url('admin/compras/' . $purchase['id'] . '/editar')) ?>"><i class="bi bi-pencil me-1"></i>Editar</a>
      <form method="post" action="<?= e(url('admin/compras/' . $purchase['id'] . '/cancelar')) ?>" onsubmit="return confirm('Cancelar esta compra?');"><?= csrf_field() ?><button class="btn btn-outline-warning"><i class="bi bi-x-circle me-1"></i>Cancelar</button></form>
    <?php endif; ?>
    <form method="post" action="<?= e(url('admin/compras/' . $purchase['id'] . '/excluir')) ?>" onsubmit="return confirm('Excluir definitivamente esta compra?<?= $purchase['status'] === 'recebido' ? ' O estoque será estornado e a conta a pagar não paga removida.' : '' ?>');"><?= csrf_field() ?><button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Excluir</button></form>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">Itens da compra</h2>
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead><tr><th>Descrição</th><th>Peça vinculada</th><th class="text-end">Qtd.</th><th class="text-end">Custo unit.</th><th class="text-end">Total</th><th></th></tr></thead>
            <tbody>
            <?php if (!$items): ?><tr><td colspan="6" class="text-center text-secondary py-4">Nenhum item adicionado.</td></tr><?php endif; ?>
            <?php foreach ($items as $item): ?>
              <tr>
                <td><?= e($item['description']) ?></td>
                <td class="small"><?= $item['part_code'] ? e($item['part_code']) : '<span class="text-secondary">sem vínculo</span>' ?></td>
                <td class="text-end"><?= rtrim(rtrim(number_format((float)$item['qty'], 2, ',', '.'), '0'), ',') ?></td>
                <td class="text-end"><?= money($item['unit_cost']) ?></td>
                <td class="text-end fw-semibold"><?= money($item['total']) ?></td>
                <td class="text-end">
                  <?php if ($isOpen): ?>
                    <form method="post" action="<?= e(url('admin/compras/' . $purchase['id'] . '/itens/' . $item['id'] . '/excluir')) ?>" onsubmit="return confirm('Remover este item?');"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i></button></form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot><tr class="fw-semibold"><td colspan="4" class="text-end">Total da compra</td><td class="text-end"><?= money($purchase['total']) ?></td><td></td></tr></tfoot>
          </table>
        </div>
      </div>
    </div>

    <?php if ($isOpen): ?>
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h6 mb-3">Adicionar item</h2>
        <form method="post" action="<?= e(url('admin/compras/' . $purchase['id'] . '/itens')) ?>" class="row g-2">
          <?= csrf_field() ?>
          <div class="col-md-5">
            <label class="form-label small">Peça do estoque</label>
            <select class="form-select" name="part_id" id="partSelect">
              <option value="">Item sem vínculo</option>
              <?php foreach ($parts as $part): ?>
                <option value="<?= (int)$part['id'] ?>" data-name="<?= e($part['name']) ?>" data-cost="<?= e(number_format((float)$part['cost'], 2, '.', '')) ?>"><?= e($part['code'] . ' — ' . $part['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-2"><label class="form-label small">Qtd.</label><input class="form-control" name="qty" value="1"></div>
          <div class="col-md-2"><label class="form-label small">Custo unit.</label><input class="form-control" name="unit_cost" id="unitCost" value=""></div>
          <div class="col-md-3 d-flex align-items-end"><button class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i>Adicionar</button></div>
          <div class="col-12"><label class="form-label small">Descrição (opcional)</label><input class="form-control" name="description" id="itemDescription" maxlength="200" placeholder="Preenchida automaticamente ao escolher a peça"></div>
        </form>
        <p class="small text-secondary mb-0 mt-2">Ao receber a compra, itens vinculados a peças dão entrada automática no estoque e uma conta a pagar é gerada.</p>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <div class="col-lg-4">
    <?php if ($isOpen): ?>
      <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
          <h2 class="h6 mb-3"><i class="bi bi-box-arrow-in-down me-1"></i>Receber compra</h2>
          <form method="post" action="<?= e(url('admin/compras/' . $purchase['id'] . '/receber')) ?>" onsubmit="return confirm('Receber a compra agora? O estoque será atualizado e uma conta a pagar será criada.');">
            <?= csrf_field() ?>
            <label class="form-label small">Vencimento da conta a pagar</label>
            <input class="form-control mb-3" type="date" name="due_date" value="<?= e($defaultDue) ?>">
            <button class="btn btn-success w-100"><i class="bi bi-check2-circle me-1"></i>Receber e lançar estoque</button>
          </form>
        </div>
      </div>
    <?php else: ?>
      <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
          <h2 class="h6">Informações</h2>
          <?php if ($purchase['status'] === 'recebido'): ?>
            <p class="small text-secondary mb-1">Compra recebida em <?= e(datetimebr($purchase['received_at'])) ?>.</p>
            <p class="small text-secondary mb-0">Estoque atualizado e conta a pagar de <strong><?= money($purchase['total']) ?></strong> gerada no financeiro.</p>
          <?php else: ?>
            <p class="small text-secondary mb-0">Compra cancelada.</p>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h6">Observações</h2>
        <p class="small text-secondary mb-0"><?= $purchase['notes'] ? nl2br(e($purchase['notes'])) : '—' ?></p>
      </div>
    </div>
  </div>
</div>

<?php if ($isOpen): ?>
<script>
(function () {
  var select = document.getElementById('partSelect');
  var cost = document.getElementById('unitCost');
  var desc = document.getElementById('itemDescription');
  if (!select) return;
  select.addEventListener('change', function () {
    var option = select.options[select.selectedIndex];
    if (option && option.value) {
      if (cost) cost.value = option.getAttribute('data-cost') || '';
      if (desc) desc.value = option.getAttribute('data-name') || '';
    }
  });
})();
</script>
<?php endif; ?>
