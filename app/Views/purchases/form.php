<?php
/** @var array $suppliers */
/** @var ?array $purchase */
$editing = !empty($purchase);
$action = $editing ? url('admin/compras/' . $purchase['id']) : url('admin/compras');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1"><?= $editing ? 'Editar compra ' . e($purchase['number']) : 'Nova compra' ?></h1>
    <p class="text-secondary small mb-0"><?= $editing ? 'Altere o fornecedor e as observações da compra.' : 'A compra é criada como solicitada; as peças são adicionadas e recebidas em seguida.' ?></p>
  </div>
  <a class="btn btn-outline-secondary" href="<?= e($editing ? url('admin/compras/' . $purchase['id']) : url('admin/compras')) ?>"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<form method="post" action="<?= e($action) ?>" class="row g-3">
  <?= csrf_field() ?>
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-body row g-3">
        <div class="col-md-6">
          <label class="form-label">Fornecedor</label>
          <select class="form-select" name="supplier_id">
            <option value="">Não informado</option>
            <?php foreach ($suppliers as $id => $name): ?><option value="<?= (int)$id ?>" <?= selected(old('supplier_id', $purchase['supplier_id'] ?? ''), $id) ?>><?= e($name) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Observações</label>
          <textarea class="form-control" name="notes" rows="4" maxlength="2000" placeholder="Condições de pagamento, prazo de entrega, etc."><?= e(old('notes', $purchase['notes'] ?? '')) ?></textarea>
        </div>
      </div>
    </div>
    <div class="d-flex gap-2 mt-3">
      <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i><?= $editing ? 'Salvar alterações' : 'Criar compra' ?></button>
      <a class="btn btn-outline-secondary" href="<?= e($editing ? url('admin/compras/' . $purchase['id']) : url('admin/compras')) ?>">Cancelar</a>
    </div>
  </div>
</form>
