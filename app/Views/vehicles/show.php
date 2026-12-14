<?php
/** @var array $vehicle */
/** @var array $client */
/** @var array $history */
/** @var array $photos */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1"><?= e($vehicle['brand'] . ' ' . $vehicle['model']) ?></h1>
    <p class="text-secondary small mb-0"><?= e($vehicle['plate'] ?: 'Sem placa') ?> · <?= $vehicle['category'] === 'motocicleta' ? 'Motocicleta' : 'Automóvel' ?></p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= e(url('admin/veiculos')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <a href="<?= e(url('admin/veiculos/' . $vehicle['id'] . '/editar')) ?>" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Editar</a>
    <a href="<?= e(url('admin/os/nova?client_id=' . $vehicle['client_id'] . '&vehicle_id=' . $vehicle['id'])) ?>" class="btn btn-primary"><i class="bi bi-clipboard-plus me-1"></i>Nova OS</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <h2 class="h6 mb-3">Ficha do veículo</h2>
        <div class="small">
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Proprietário</span><a href="<?= e(url('admin/clientes/' . $client['id'])) ?>"><?= e($client['name']) ?></a></div>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Ano fab./modelo</span><span><?= e(($vehicle['year_manuf'] ?: '—') . ' / ' . ($vehicle['year_model'] ?: '—')) ?></span></div>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Cor</span><span><?= e($vehicle['color'] ?: '—') ?></span></div>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Combustível</span><span><?= e($vehicle['fuel'] ?: '—') ?></span></div>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Quilometragem</span><span><?= $vehicle['mileage'] !== null ? number_format((int)$vehicle['mileage'], 0, ',', '.') . ' km' : '—' ?></span></div>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">RENAVAM</span><span><?= e($vehicle['renavam'] ?: '—') ?></span></div>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Chassi</span><span class="font-monospace"><?= e($vehicle['chassis'] ?: '—') ?></span></div>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Motor</span><span><?= e($vehicle['engine_number'] ?: '—') ?></span></div>
          <?php if ($vehicle['category'] === 'motocicleta'): ?>
            <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Cilindrada</span><span><?= e($vehicle['engine_size'] ?: '—') ?></span></div>
            <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Transmissão</span><span><?= e($vehicle['transmission'] ?: '—') ?></span></div>
          <?php else: ?>
            <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Portas</span><span><?= e($vehicle['doors'] ?: '—') ?></span></div>
            <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Câmbio</span><span><?= e($vehicle['transmission'] ?: '—') ?></span></div>
            <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Motorização</span><span><?= e($vehicle['engine_size'] ?: '—') ?></span></div>
          <?php endif; ?>
        </div>
        <?php if ($vehicle['notes']): ?><hr><div class="small text-secondary mb-1">Observações</div><div class="small"><?= nl2br(e($vehicle['notes'])) ?></div><?php endif; ?>
      </div>
    </div>
    <div class="card border-0 shadow-sm mt-3">
      <div class="card-body">
        <?php require ROOT_PATH . '/app/Views/vehicles/_photos.php'; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <h2 class="h6 mb-3">Histórico de manutenção</h2>
        <div class="timeline">
          <?php if (!$history): ?><div class="text-secondary small">Nenhuma manutenção registrada para este veículo.</div><?php endif; ?>
          <?php foreach ($history as $h): ?>
            <div class="timeline-item">
              <div class="d-flex justify-content-between">
                <a href="<?= e(url('admin/os/' . $h['id'])) ?>" class="fw-semibold small"><?= e($h['number']) ?></a>
                <span class="small text-secondary"><?= e(datebr($h['created_at'])) ?></span>
              </div>
              <div class="small text-secondary"><?= e(mb_strimwidth($h['complaint'] ?: 'Manutenção', 0, 100, '…')) ?></div>
              <div class="mt-1"><?= status_badge($h['status']) ?> <span class="small text-secondary ms-1"><?= $h['mileage_in'] ? number_format((int)$h['mileage_in'], 0, ',', '.') . ' km' : '' ?></span>
                <?php if ($h['mechanic_name']): ?><span class="small text-secondary ms-1"><i class="bi bi-wrench-adjustable"></i> <?= e($h['mechanic_name']) ?></span><?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>
