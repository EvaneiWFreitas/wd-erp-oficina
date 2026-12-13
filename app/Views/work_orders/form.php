<?php
/** @var ?array $os */
/** @var array $clients */
/** @var array $vehicles */
/** @var array $mechanics */
/** @var int $preClient */
/** @var int $preVehicle */
$action = $os ? url('admin/os/' . $os['id']) : url('admin/os');
$clientId = old('client_id', $os['client_id'] ?? ($preClient ?: ''));
$vehicleId = old('vehicle_id', $os['vehicle_id'] ?? ($preVehicle ?: ''));
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1"><?= $os ? 'Editar OS ' . e($os['number']) : 'Nova ordem de serviço' ?></h1>
    <p class="text-secondary small mb-0"><?= $os ? 'Atualize os dados de entrada e diagnóstico' : 'Selecione o cliente e o veículo para abrir a OS' ?></p>
  </div>
  <a href="<?= e($os ? url('admin/os/' . $os['id']) : url('admin/os')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>
<form method="post" action="<?= e($action) ?>" class="card border-0 shadow-sm">
  <?= csrf_field() ?>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Cliente *</label>
        <select class="form-select" name="client_id" id="osClient" required>
          <option value="">— Selecione o cliente —</option>
          <?php foreach ($clients as $id => $label): ?><option value="<?= (int)$id ?>" <?= selected($clientId, $id) ?>><?= e($label) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Veículo / motocicleta *</label>
        <select class="form-select" name="vehicle_id" id="osVehicle" required>
          <option value="">— Selecione o veículo —</option>
          <?php foreach ($vehicles as $v): ?>
            <option value="<?= (int)$v['id'] ?>" data-client="<?= (int)$v['client_id'] ?>" <?= selected($vehicleId, $v['id']) ?>>
              <?= e($v['brand'] . ' ' . $v['model'] . ' — ' . ($v['plate'] ?: 'sem placa')) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <div class="form-text"><a href="<?= e(url('admin/veiculos/novo')) ?>" target="_blank">Cadastrar novo veículo</a></div>
      </div>
      <div class="col-md-4">
        <label class="form-label">Mecânico responsável</label>
        <select class="form-select" name="mechanic_id">
          <option value="">— Não atribuído —</option>
          <?php foreach ($mechanics as $id => $label): ?><option value="<?= (int)$id ?>" <?= selected(old('mechanic_id', $os['mechanic_id'] ?? ''), $id) ?>><?= e($label) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2"><label class="form-label">KM de entrada</label><input class="form-control" type="number" name="mileage_in" value="<?= e(old('mileage_in', $os['mileage_in'] ?? '')) ?>"></div>
      <div class="col-md-3">
        <label class="form-label">Combustível</label>
        <select class="form-select" name="fuel_level">
          <?php foreach (['' => '—', 'reserva' => 'Reserva', '1/4' => '1/4', '1/2' => '1/2', '3/4' => '3/4', 'cheio' => 'Cheio'] as $k => $lbl): ?>
            <option value="<?= e($k) ?>" <?= selected(old('fuel_level', $os['fuel_level'] ?? ''), $k) ?>><?= e($lbl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3"><label class="form-label">Previsão de entrega</label><input class="form-control" type="date" name="expected_delivery" value="<?= e(old('expected_delivery', input_date($os['expected_delivery'] ?? null))) ?>"></div>
      <div class="col-12"><label class="form-label">Reclamação / solicitação do cliente</label><textarea class="form-control" name="complaint" rows="3" placeholder="Descreva o que o cliente relatou"><?= e(old('complaint', $os['complaint'] ?? '')) ?></textarea></div>
      <div class="col-12"><label class="form-label">Diagnóstico técnico</label><textarea class="form-control" name="diagnosis" rows="3" placeholder="Diagnóstico realizado pelo mecânico"><?= e(old('diagnosis', $os['diagnosis'] ?? '')) ?></textarea></div>
      <div class="col-12"><label class="form-label">Observações internas</label><textarea class="form-control" name="notes" rows="2"><?= e(old('notes', $os['notes'] ?? '')) ?></textarea></div>
    </div>
  </div>
  <div class="card-footer bg-body d-flex justify-content-end gap-2 py-3">
    <a href="<?= e($os ? url('admin/os/' . $os['id']) : url('admin/os')) ?>" class="btn btn-outline-secondary">Cancelar</a>
    <button class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i><?= $os ? 'Salvar alterações' : 'Criar OS' ?></button>
  </div>
</form>
<script>
(function () {
  const client = document.getElementById('osClient');
  const vehicle = document.getElementById('osVehicle');
  const all = Array.from(vehicle.querySelectorAll('option[data-client]')).map(o => ({ el: o, client: o.getAttribute('data-client'), html: o.outerHTML }));
  function filter() {
    const c = client.value;
    const current = vehicle.value;
    vehicle.innerHTML = '<option value="">— Selecione o veículo —</option>';
    all.filter(o => !c || o.client === c).forEach(o => vehicle.insertAdjacentHTML('beforeend', o.html));
    if (Array.from(vehicle.options).some(o => o.value === current)) vehicle.value = current;
  }
  client.addEventListener('change', filter);
  filter();
})();
</script>
