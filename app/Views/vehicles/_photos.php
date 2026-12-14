<?php
/** @var array $photos */
/** @var string $route */
$vehicleId = (int)($vehicle['id'] ?? $record['id'] ?? 0);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="h6 mb-0">Fotos do veículo</h2>
  <span class="badge text-bg-light border"><?= count($photos) ?></span>
</div>
<form method="post" action="<?= e(url($route . '/' . $vehicleId . '/fotos')) ?>" enctype="multipart/form-data" class="d-flex gap-2 mb-3">
  <?= csrf_field() ?>
  <input class="form-control form-control-sm" type="file" name="photo" accept="image/jpeg,image/png,image/webp" required>
  <button class="btn btn-sm btn-primary text-nowrap"><i class="bi bi-upload me-1"></i>Enviar</button>
</form>
<?php if ($photos): ?>
  <div class="row g-2">
    <?php foreach ($photos as $p): ?>
      <div class="col-6">
        <div class="position-relative">
          <a href="<?= e(medias($p['file_path'])) ?>" target="_blank" rel="noopener">
            <img src="<?= e(medias($p['file_path'])) ?>" alt="Foto do veículo" loading="lazy" class="w-100 rounded border" style="aspect-ratio:4/3;object-fit:cover">
          </a>
          <form method="post" action="<?= e(url($route . '/' . $vehicleId . '/fotos/' . $p['id'] . '/excluir')) ?>" class="position-absolute top-0 end-0 m-1" onsubmit="return confirm('Remover esta foto?');">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-danger" title="Remover"><i class="bi bi-trash"></i></button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="text-secondary small">Nenhuma foto cadastrada. Envie a primeira imagem acima.</div>
<?php endif; ?>
