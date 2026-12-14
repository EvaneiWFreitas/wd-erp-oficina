<?php
/** @var array $commission */
/** @var array $mechanics */
/** @var array $statuses */
$c = $commission;
?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
  <div>
    <nav aria-label="breadcrumb"><ol class="breadcrumb small mb-1"><li class="breadcrumb-item"><a href="<?= e(url('admin/comissoes')) ?>">Comissões</a></li><li class="breadcrumb-item"><a href="<?= e(url('admin/comissoes/' . $c['id'])) ?>">#<?= (int)$c['id'] ?></a></li><li class="breadcrumb-item active">Editar</li></ol></nav>
    <h1 class="h4 mb-0">Editar comissão #<?= (int)$c['id'] ?></h1>
  </div>
  <a href="<?= e(url('admin/comissoes/' . $c['id'])) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<form method="post" action="<?= e(url('admin/comissoes/' . $c['id'])) ?>" class="row g-3">
  <?= csrf_field() ?>
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-body row g-3">
        <div class="col-md-6">
          <label class="form-label">Mecânico</label>
          <select class="form-select" name="mechanic_id" required>
            <?php foreach ($mechanics as $mid => $label): ?><option value="<?= (int)$mid ?>" <?= selected($c['mechanic_id'], $mid) ?>><?= e($label) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Status</label>
          <select class="form-select" name="status">
            <?php foreach ($statuses as $k => $label): ?><option value="<?= e($k) ?>" <?= selected($c['status'], $k) ?>><?= e($label) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Base (mão de obra)</label>
          <input class="form-control" inputmode="decimal" data-money name="base_amount" id="baseAmount" value="<?= e(number_format((float)$c['base_amount'], 2, ',', '.')) ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Percentual (%)</label>
          <input class="form-control" type="number" step="0.01" min="0" name="pct" id="pct" value="<?= e(number_format((float)$c['pct'], 2, '.', '')) ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Valor da comissão</label>
          <input class="form-control" inputmode="decimal" data-money name="amount" id="amount" value="<?= e(number_format((float)$c['amount'], 2, ',', '.')) ?>">
          <div class="form-text">Deixe 0,00 para calcular base × percentual.</div>
        </div>
        <?php if ($c['paid_at']): ?>
          <div class="col-12"><div class="small text-secondary">Paga em <?= e(datetimebr($c['paid_at'])) ?>. Ao mudar o status para "Paga" a data é mantida; para outros status é removida.</div></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="d-flex gap-2 mt-3">
      <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Salvar comissão</button>
      <a class="btn btn-outline-secondary" href="<?= e(url('admin/comissoes/' . $c['id'])) ?>">Cancelar</a>
    </div>
  </div>
</form>
<script>
(function () {
  var base = document.getElementById('baseAmount');
  var pct = document.getElementById('pct');
  var amount = document.getElementById('amount');
  function num(el) {
    var v = (el.value || '').replace(/\./g, '').replace(',', '.');
    var n = parseFloat(v);
    return isNaN(n) ? 0 : n;
  }
  function update() {
    var total = num(base) * num(pct) / 100;
    amount.value = total.toFixed(2).replace('.', ',');
  }
  if (base && pct && amount) {
    base.addEventListener('input', update);
    pct.addEventListener('input', update);
  }
})();
</script>
