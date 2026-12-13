<?php
/** @var ?array $budget */
/** @var array $clients */
/** @var array $vehicles */
/** @var int $preClient */
/** @var int $preVehicle */
$action = $budget ? url('admin/orcamentos/' . $budget['id']) : url('admin/orcamentos');
$clientId = old('client_id', $budget['client_id'] ?? ($preClient ?: ''));
$vehicleId = old('vehicle_id', $budget['vehicle_id'] ?? ($preVehicle ?: ''));
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0"><?= $budget ? 'Editar orçamento ' . e($budget['number']) : 'Novo orçamento' ?></h1>
  <a href="<?= e($budget ? url('admin/orcamentos/' . $budget['id']) : url('admin/orcamentos')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>
<form method="post" action="<?= e($action) ?>" class="card border-0 shadow-sm">
  <?= csrf_field() ?>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Cliente *</label>
        <select class="form-select" name="client_id" id="bClient" required>
          <option value="">— Selecione o cliente —</option>
          <?php foreach ($clients as $id => $label): ?><option value="<?= (int)$id ?>" <?= selected($clientId, $id) ?>><?= e($label) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Veículo *</label>
        <select class="form-select" name="vehicle_id" id="bVehicle" required>
          <option value="">— Selecione o veículo —</option>
          <?php foreach ($vehicles as $v): ?>
            <option value="<?= (int)$v['id'] ?>" data-client="<?= (int)$v['client_id'] ?>" <?= selected($vehicleId, $v['id']) ?>><?= e($v['brand'] . ' ' . $v['model'] . ' — ' . ($v['plate'] ?: 'sem placa')) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3"><label class="form-label">Válido até</label><input class="form-control" type="date" name="valid_until" value="<?= e(old('valid_until', input_date($budget['valid_until'] ?? date('Y-m-d', strtotime('+7 days'))))) ?>"></div>
      <div class="col-md-9"><label class="form-label">Observações / termos</label><input class="form-control" name="notes" value="<?= e(old('notes', $budget['notes'] ?? '')) ?>" placeholder="Condições de pagamento, garantia, observações"></div>
    </div>
  </div>
  <div class="card-footer bg-body d-flex justify-content-end gap-2 py-3">
    <a href="<?= e($budget ? url('admin/orcamentos/' . $budget['id']) : url('admin/orcamentos')) ?>" class="btn btn-outline-secondary">Cancelar</a>
    <button class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i><?= $budget ? 'Salvar' : 'Criar orçamento' ?></button>
  </div>
</form>
<script>
(function () {
  const client = document.getElementById('bClient');
  const vehicle = document.getElementById('bVehicle');
  const all = Array.from(vehicle.querySelectorAll('option[data-client]')).map(o => ({ client: o.getAttribute('data-client'), html: o.outerHTML }));
  function filter() {
    const c = client.value, current = vehicle.value;
    vehicle.innerHTML = '<option value="">— Selecione o veículo —</option>';
    all.filter(o => !c || o.client === c).forEach(o => vehicle.insertAdjacentHTML('beforeend', o.html));
    if (Array.from(vehicle.options).some(o => o.value === current)) vehicle.value = current;
  }
  client.addEventListener('change', filter);
  filter();
})();
</script>
